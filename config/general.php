<?php

use craft\config\GeneralConfig;
use craft\helpers\App;

$environment = strtolower(App::env('CRAFT_ENVIRONMENT'));
$isDev = $environment === 'dev';
$isProd = $environment === 'production';
$runQueueAutomatically = App::env('RUN_QUEUE_AUTOMATICALLY') === 'true';
$securityKey = App::env('SECURITY_KEY');

$config = GeneralConfig::create()
    ->defaultCpLanguage('nl')
    ->loginPath('admin')
    ->pageTrigger('?page')
    ->allowUpdates(false)
    ->omitScriptNameInUrls(true)
    ->addTrailingSlashesToUrls(true)
    ->enableGql(false)
    ->errorTemplatePrefix('_errors/')
    ->aliases([
        '@webroot' => dirname(__DIR__) . '/public',
        '@web' => App::env('APP_URL'),
    ])
    ->preventUserEnumeration(true)
    ->requireMatchingUserAgentForSession(!$isDev)
    ->maxInvalidLogins(5)
    ->elevatedSessionDuration('PT15M')
    ->defaultTokenDuration('P7D')
    ->previewTokenDuration('P7D')
    ->verificationCodeDuration('P7D')
    ->cacheDuration('P28D')
    ->preloadSingles(true)
    ->defaultWeekStartDay(1)
    ->convertFilenamesToAscii(true)
    ->limitAutoSlugsToAscii(true)
    ->maxUploadFileSize(67_108_864)
    ->allowedFileExtensions([
        'jpg',
        'png',
        'jpeg',
        'gif',
        'svg',
        'mp4',
        'mov',
        'mp3',
        'wav',
        'pdf',
        'json',
        'csv',
    ])
    ->transformSvgs(false)
    ->upscaleImages(false)
    ->generateTransformsBeforePageLoad(true)
    ->revAssetUrls(true)
    ->sendContentLengthHeader(true)
    ->runQueueAutomatically($runQueueAutomatically)
    ->devMode($isDev)
    ->allowAdminChanges($isDev)
    ->disallowRobots(!$isProd);

if ($securityKey) {
    $config->securityKey($securityKey);
}

return $config;
