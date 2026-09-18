<?php

declare(strict_types=1);

return [
    'driver' => 'sqlite',
    'sqlite_path' => getenv('DB_SQLITE_PATH')
        ?: dirname(__DIR__) . '/database/his.sqlite',
];