<?php

namespace app\controllers;

use app\services\UrlService;
use yii\db\Exception;
use yii\web\NotFoundHttpException;

class RedirectController extends \yii\web\Controller
{
    private UrlService $urlService;

    public function __construct($id, $module, UrlService $urlService, $config = [])
    {
        $this->urlService = $urlService;
        parent::__construct($id, $module, $config);
    }

    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionIndex(string $code): \yii\web\Response
    {
        $url = $this->urlService->resolveUrl($code);

        return $this->redirect($url->original_url);
    }
}