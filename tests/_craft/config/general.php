<?php

use craft\helpers\App;

return [
    'devMode' => true,
    'securityKey' => App::env('SECURITY_KEY'),
    // Keeps published control panel resources (cpresources/) out of the package root
    'aliases' => [
        '@webroot' => dirname(__DIR__) . '/web',
    ],
];
