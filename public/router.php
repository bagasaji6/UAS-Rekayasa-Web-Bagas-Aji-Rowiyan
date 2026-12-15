<?php

declare(strict_types=1);

define('LARAVEL_START', microtime(true));

use App\Models\Koleksi;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$publicPath = __DIR__;
$filePath = realpath($publicPath.$uri);

if ($uri !== '/' && $filePath && str_starts_with($filePath, $publicPath) && is_file($filePath)) {
    return false;
}

if (str_starts_with($uri, '/media/')) {
    $storageFile = realpath(dirname(__DIR__).'/storage/app/public/'.substr($uri, 7));

    if ($storageFile && str_starts_with($storageFile, dirname(__DIR__).'/storage/app/public/') && is_file($storageFile)) {
        header('Content-Type: '.(mime_content_type($storageFile) ?: 'application/octet-stream'));
        readfile($storageFile);
        exit;
    }

    http_response_code(404);
    exit;
}

$databaseName = getenv('DB_NAME');
if ($databaseName !== false) {
    putenv('DB_DATABASE='.$databaseName);
    $_ENV['DB_DATABASE'] = $databaseName;
    $_SERVER['DB_DATABASE'] = $databaseName;
}

require dirname(__DIR__).'/vendor/autoload.php';

$app = require dirname(__DIR__).'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

foreach ([
    dirname(__DIR__).'/storage',
    dirname(__DIR__).'/storage/app',
    dirname(__DIR__).'/storage/app/public',
    dirname(__DIR__).'/storage/framework',
    dirname(__DIR__).'/storage/framework/cache',
    dirname(__DIR__).'/storage/framework/cache/data',
    dirname(__DIR__).'/storage/framework/sessions',
    dirname(__DIR__).'/storage/framework/views',
    dirname(__DIR__).'/storage/logs',
] as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
}

if (! Schema::hasTable('koleksis')) {
    $kernel->call('migrate', ['--force' => true]);
}

if (! User::query()->exists() || ! Koleksi::query()->exists()) {
    $kernel->call('db:seed', ['--force' => true]);
}

if (file_exists($maintenance = dirname(__DIR__).'/storage/framework/maintenance.php')) {
    require $maintenance;
}

$app->handleRequest(Request::capture());
