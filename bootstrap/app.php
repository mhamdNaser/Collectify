<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();

if (is_file(__DIR__.'/hostinger.flag')) {
    $private = dirname(__DIR__, 3).'/private';
    require_once __DIR__.'/hostinger-storage.php';
    prepareHostingerStorage($private, __DIR__);
    $app->useEnvironmentPath($private);
    $app->useStoragePath($private.'/storage');
}
return $app;
