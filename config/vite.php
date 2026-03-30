<?php
/**
 * Vite plugin for Craft CMS 3.x
 *
 * Allows the use of the Vite.js next generation frontend tooling with Craft CMS
 *
 * @link      https://nystudio107.com
 * @copyright Copyright (c) 2021 nystudio107
 */

use craft\helpers\App;

return [
    'useDevServer'    => App::env('CRAFT_ENVIRONMENT') === 'dev',
    'manifestPath'    => '@webroot/dist/manifest.json',
    'devServerPublic' => 'http://localhost:4018/',
    'serverPublic'    => '/dist/',
    'errorEntry'      => '/resources/js/app.js',
];