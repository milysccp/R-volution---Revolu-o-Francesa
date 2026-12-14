<?php

// Exibe erros nativos do PHP na tela para diagnóstico imediato
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Garante que todas as pastas necessárias de storage e cache existam em /tmp
$tmpDirs = [
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/testing',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Verifica se a pasta vendor foi instalada no deploy da Vercel
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    die('Erro: pasta vendor/autoload.php nao encontrada na Vercel.');
}

require __DIR__ . '/../public/index.php';