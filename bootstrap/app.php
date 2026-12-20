<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();

require_once __DIR__.'/hosting-path.php';
require_once __DIR__.'/hostinger-storage.php';
$root = dirname(__DIR__);
$runtime = hostingRoot($root);
prepareHostingerStorage($runtime, __DIR__);
if ($runtime !== $root) {
    $app->useEnvironmentPath($runtime);
    $app->useStoragePath($runtime.'/storage');
}
return $app;
