<?php

namespace modules\controllers;

use Craft;
use craft\web\Controller;
use yii\web\Response;

class PingController extends Controller
{
    protected array|int|bool $allowAnonymous = true;

    public function actionIndex(): Response
    {
        return $this->asJson([
            'pong' => true,
            'timestamp' => date(DATE_ATOM),
            'environment' => Craft::$app->env,
            'craftVersion' => Craft::$app->getVersion(),
            'phpVersion' => PHP_VERSION,
        ]);
    }
}
