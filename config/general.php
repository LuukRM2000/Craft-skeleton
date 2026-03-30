<?php

use craft\helpers\App;
use craft\helpers\ConfigHelper;

$isDev = App::env('CRAFT_ENVIRONMENT') === 'dev';
$isProd = App::env('CRAFT_ENVIRONMENT') === 'production';
$runQueueAutomatically = App::env('RUN_QUEUE_AUTOMATICALLY') === 'true';

return [
    'securityKey'       => App::env('SECURITY_KEY'),
    'allowUpdates'      => false, // Use composer update
    'defaultCpLanguage' => 'nl',
    'loginPath'         => 'admin',
    'pageTrigger'       => '?page',

    'omitScriptNameInUrls'     => true,
    'addTrailingSlashesToUrls' => true,
    'limitAutoSlugsToAscii'    => true,
    'enableGql'                => false,

    'transformSvgs' => false,
    'upscaleImages' => false,
    'revAssetUrls'  => true,

    'previewTokenDuration'     => ConfigHelper::durationInSeconds(new DateInterval('P7D')),

    'aliases' => [
        '@webroot' => dirname(__DIR__) . '/public',
        '@web'     => App::env('APP_URL'),
    ],

    'runQueueAutomatically' => $runQueueAutomatically, // use ./craft queue/listen --isolate=0
    'devMode'               => $isDev, // ! $isProd
    'allowAdminChanges'     => $isDev,
    'disallowRobots'        => ! $isProd,
];
