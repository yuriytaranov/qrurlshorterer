<?php

namespace app\controllers;

use app\services\UrlService;
use Yii;

class UrlController extends \yii\web\Controller
{
    private UrlService $urlService;

    public function __construct($id, $module, UrlService $urlService, $config = [])
    {
        $this->urlService = $urlService;
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * @throws \Throwable
     */
    public function actionCreateShortUrl(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $url = Yii::$app->request->post('url');

        if (!$url) {
            return ['success' => false, 'error' => 'URL не указан'];
        }

        return $this->urlService->createShortUrl($url);
    }
}