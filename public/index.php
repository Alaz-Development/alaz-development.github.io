<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Paylaşımlı hosting ilk kurulum koruması: .env veya APP_KEY yoksa otomatik oluştur (500 hatasını önler)
(static function (): void {
    $root = dirname(__DIR__);

    foreach ([
        $root.'/storage/app/public',
        $root.'/storage/framework/cache/data',
        $root.'/storage/framework/sessions',
        $root.'/storage/framework/views',
        $root.'/storage/logs',
        $root.'/bootstrap/cache',
    ] as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    $envPath = $root.'/.env';
    $examplePath = $root.'/.env.example';

    if (! file_exists($envPath) && file_exists($examplePath)) {
        @copy($examplePath, $envPath);
    }

    if (file_exists($envPath) && is_writable($envPath)) {
        $envContent = (string) @file_get_contents($envPath);
        if (! preg_match('/^APP_KEY=base64:.+$/m', $envContent)) {
            $newKey = 'base64:'.base64_encode(random_bytes(32));
            if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
                $envContent = (string) preg_replace('/^APP_KEY=.*$/m', 'APP_KEY='.$newKey, $envContent, 1);
            } else {
                $envContent = "APP_KEY={$newKey}\n".$envContent;
            }
            @file_put_contents($envPath, $envContent);
        }
    }
})();

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
