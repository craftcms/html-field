<?php

use craft\helpers\App;

// Use Craft's own CRAFT_DB_* names, so tests/.env replaces any that a Craft project's
// shell, such as a DDEV container, already sets for its database.
return [
    'dsn' => App::env('CRAFT_DB_DSN'),
    'user' => App::env('CRAFT_DB_USER'),
    'password' => App::env('CRAFT_DB_PASSWORD'),
    'schema' => App::env('CRAFT_DB_SCHEMA'),
    'tablePrefix' => App::env('CRAFT_DB_TABLE_PREFIX'),
];
