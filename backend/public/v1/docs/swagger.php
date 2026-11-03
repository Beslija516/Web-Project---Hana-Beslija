<?php
require __DIR__ . '/../../../vendor/autoload.php';

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base = preg_replace('#/public/v1/docs$#', '', $path);
define('API_BASE_URL', $scheme . '://' . $_SERVER['HTTP_HOST'] . $base);

require_once __DIR__ . '/doc_setup.php';
foreach (glob(__DIR__ . '/paths/*.php') as $file) {
    require_once $file;
}

$openapi = (new \OpenApi\Generator())->generate([
    __DIR__ . '/doc_setup.php',
    __DIR__ . '/paths',
]);

header('Content-Type: application/json');
echo $openapi->toJson();
