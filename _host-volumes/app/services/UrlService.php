<?php

namespace app\services;

use app\models\Url;
use app\models\UrlLog;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Exception;
use RuntimeException;
use Yii;
use yii\web\NotFoundHttpException;

class UrlService
{
    private const CACHE_TTL = 3600;
    private const CACHE_PREFIX = 'short_url:';

    /**
     * @throws \Throwable
     */
    public function createShortUrl(string $url): array
    {
        $model = new Url();
        $model->original_url = $url;

        if (!$model->validate('original_url')) {
            return ['success' => false, 'error' => $model->getFirstError('original_url')];
        }

        if (!$this->isUrlAccessible($url)) {
            return ['success' => false, 'error' => 'Данный URL не доступен'];
        }

        $model = Yii::$app->db->transaction(function () use ($url) {
            $existing = Url::findOne(['original_url' => $url]);
            if ($existing) return $existing;

            $model = new Url();
            $model->original_url = $url;
            $model->short_code = Url::generateShortCode();
            if (!$model->save()) {
                throw new RuntimeException(implode(', ', $model->getFirstErrors()));
            }
            return $model;
        });

        $this->cacheUrl($model);

        $shortUrl = Yii::$app->request->hostInfo . '/' . $model->short_code;

        $qrCodeData = $this->generateQRCode($shortUrl);
        if (!$qrCodeData) {
            return ['success' => false, 'error' => 'Ошибка генерации QR-кода'];
        }

        return [
            'success'    => true,
            'short_url'  => $shortUrl,
            'short_code' => $model->short_code,
            'qr_code'    => $qrCodeData,
        ];
    }

    /**
     * @throws NotFoundHttpException
     * @throws \yii\db\Exception
     */
    public function resolveUrl(string $code): Url
    {
        $url = $this->findByCode($code);

        if (!$url) {
            throw new NotFoundHttpException('URL не найден');
        }

        $this->logVisit($url);
        $this->incrementClicks($url);

        return $url;
    }

    private function findByCode(string $code): ?Url
    {
        $cacheKey = self::CACHE_PREFIX . $code;

        $cached = Yii::$app->cache->get($cacheKey);
        if ($cached !== false) {
            return $cached;
        }

        $url = Url::findOne(['short_code' => $code]);
        if ($url) {
            $this->cacheUrl($url);
        }

        return $url;
    }

    private function cacheUrl(Url $url): void
    {
        Yii::$app->cache->set(
            self::CACHE_PREFIX . $url->short_code,
            $url,
            self::CACHE_TTL
        );
    }

    private function invalidateCache(Url $url): void
    {
        Yii::$app->cache->delete(self::CACHE_PREFIX . $url->short_code);
    }

    /**
     * @throws \yii\db\Exception
     */
    private function logVisit(Url $url): void
    {
        $log = new UrlLog();
        $log->url_id = $url->id;
        $log->ip_address = Yii::$app->request->userIP;
        $log->user_agent = Yii::$app->request->userAgent;
        if(!$log->save()) {
            throw new RuntimeException(implode(', ', $log->getFirstErrors()));
        }
    }

    private function incrementClicks(Url $url): void
    {
        $url->clicks++;

        if (!$url->save()) {
            Yii::error('Ошибка обновления счётчика кликов для: ' . $url->short_code);
            return;
        }

        $this->invalidateCache($url);
        $this->cacheUrl($url);
    }

    private function isUrlAccessible(string $url): bool
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_MAXFILESIZE, 1024);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $httpCode > 0 && $httpCode < 400;
    }

    private function generateQRCode(string $url): ?string
    {
        try {
            $qrCode = new QrCode(
                data: $url,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::Low,
                size: 300,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(0, 0, 0),
                backgroundColor: new Color(255, 255, 255)
            );

            $result = (new PngWriter())->write($qrCode);

            return 'data:image/png;base64,' . base64_encode($result->getString());

        } catch (Exception $e) {
            Yii::error('Ошибка генерации QR кода: ' . $e->getMessage());
            return null;
        }
    }
}