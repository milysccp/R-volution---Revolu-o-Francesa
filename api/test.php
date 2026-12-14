<?php
header('Content-Type: text/plain; charset=utf-8');
echo "PHP OK! Versao: " . PHP_VERSION . "\n";
echo "Vendor existe? " . (file_exists(__DIR__ . '/../vendor/autoload.php') ? 'SIM' : 'NAO');