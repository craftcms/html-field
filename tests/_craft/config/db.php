<?php

use craft\helpers\App;

// Use Craft's own CRAFT_DB_* names, so tests/.env replaces any that a Craft project's
// shell, such as a DDEV container, already sets for its database.
// Craft doesn't set the driver from a DSN given here, and MySQL needs it to pick the
// utf8mb4 charset, so tests/.env sets both.
return [
    'dsn' => App::env('CRAFT_DB_DSN'),
    'driver' => App::env('CRAFT_DB_DRIVER'),
    'user' => App::env('CRAFT_DB_USER'),
    'password' => App::env('CRAFT_DB_PASSWORD'),
    'schema' => App::env('CRAFT_DB_SCHEMA'),
    'tablePrefix' => App::env('CRAFT_DB_TABLE_PREFIX'),
];
