<?php

/*
|--------------------------------------------------------------------------
| CONFIGURAÇÃO
|--------------------------------------------------------------------------
*/

$projectName = 'NinjaCat';

/*
| Este index.php está em:
| public_html/proj-namelib/index.php
|
| O projeto real está em:
| public_html/projetos/namelib
*/

$projectDirectory = dirname(__DIR__) . '/proj/ninjacat/';

/*
|--------------------------------------------------------------------------
| Inicialização
|--------------------------------------------------------------------------
*/

define('LARAVEL_START', microtime(true));

$projectDirectory = rtrim($projectDirectory, '/\\');

$autoloadFile = $projectDirectory . '/vendor/autoload.php';
$bootstrapFile = $projectDirectory . '/bootstrap/app.php';
$maintenanceFile = $projectDirectory . '/storage/framework/maintenance.php';

/*
|--------------------------------------------------------------------------
| Verificação dos caminhos
|--------------------------------------------------------------------------
*/

if (!is_dir($projectDirectory)) {
    http_response_code(500);

    exit(
        'Erro 500: o diretório do projeto não foi encontrado: ' .
        htmlspecialchars($projectDirectory, ENT_QUOTES, 'UTF-8')
    );
}

if (!is_file($autoloadFile)) {
    http_response_code(500);

    exit(
        'Erro 500: o autoload do Composer não foi encontrado: ' .
        htmlspecialchars($autoloadFile, ENT_QUOTES, 'UTF-8')
    );
}

if (!is_file($bootstrapFile)) {
    http_response_code(500);

    exit(
        'Erro 500: o bootstrap do Laravel não foi encontrado: ' .
        htmlspecialchars($bootstrapFile, ENT_QUOTES, 'UTF-8')
    );
}

/*
|--------------------------------------------------------------------------
| Modo de manutenção
|--------------------------------------------------------------------------
*/

if (is_file($maintenanceFile)) {
    require $maintenanceFile;
}

/*
|--------------------------------------------------------------------------
| Composer e Laravel
|--------------------------------------------------------------------------
*/

require $autoloadFile;

$app = require_once $bootstrapFile;

/*
|--------------------------------------------------------------------------
| Define a pasta onde este index.php está como public_path()
|--------------------------------------------------------------------------
*/

if (method_exists($app, 'usePublicPath')) {
    $app->usePublicPath(__DIR__);
}

/*
|--------------------------------------------------------------------------
| Laravel 11 e 12
|--------------------------------------------------------------------------
*/

if (method_exists($app, 'handleRequest')) {
    $request = Illuminate\Http\Request::capture();

    $app->handleRequest($request);

    exit;
}

/*
|--------------------------------------------------------------------------
| Laravel 8, 9 e 10
|--------------------------------------------------------------------------
*/

$kernel = $app->make(
    Illuminate\Contracts\Http\Kernel::class
);

$request = Illuminate\Http\Request::capture();

$response = $kernel->handle($request);

$response->send();

$kernel->terminate($request, $response);