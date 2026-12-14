<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

try {
    $dirs = [
        '/tmp/storage/app/public',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/testing',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
        '/tmp/bootstrap/cache',
    ];

    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    $forcedEnv = [
        'APP_DEBUG'          => 'true',
        'APP_CONFIG_CACHE'   => '/tmp/bootstrap/cache/config.php',
        'APP_EVENTS_CACHE'   => '/tmp/bootstrap/cache/events.php',
        'APP_PACKAGES_CACHE' => '/tmp/bootstrap/cache/packages.php',
        'APP_ROUTES_CACHE'   => '/tmp/bootstrap/cache/routes.php',
        'APP_SERVICES_CACHE' => '/tmp/bootstrap/cache/services.php',
        'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
        'DB_CONNECTION'      => 'array',
        'CACHE_STORE'        => 'array',
        'SESSION_DRIVER'     => 'cookie',
        'LOG_CHANNEL'        => 'stderr',
    ];

    foreach ($forcedEnv as $key => $val) {
        putenv("$key=$val");
        $_ENV[$key] = $val;
        $_SERVER[$key] = $val;
    }

    require __DIR__ . '/../public/index.php';

} catch (\Throwable $e) {
    http_response_code(200);
    header('Content-Type: text/plain; charset=utf-8');
    echo "ERRO DIAGNOSTICADO:\n";
    echo $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . " linha " . $e->getLine() . "\n\n";
    echo $e->getTraceAsString();
}