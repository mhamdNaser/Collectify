<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$private = dirname(__DIR__, 3).'/private';
function reportCheck(string $name, bool $ok): void {
    echo $name.' '.($ok?'OK':'FAILED').PHP_EOL;
}
reportCheck('PHP 8.2+', PHP_VERSION_ID >= 80200);
reportCheck('Hostinger flag', is_file(__DIR__.'/hostinger.flag'));
reportCheck('Environment file', is_readable($private.'/.env'));
reportCheck('Autoloader', is_readable($root.'/vendor/autoload.php'));
try {
    require $root.'/vendor/autoload.php';
    $app = require __DIR__.'/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    foreach (['logs','framework/views','framework/sessions','framework/cache/data'] as $dir) {
        reportCheck($dir, is_writable(storage_path($dir)));
    }
    reportCheck('Bootstrap cache', is_writable(__DIR__.'/cache'));
    $app->make('encrypter');
    reportCheck('Application key', true);
    reportCheck('Session driver file', config('session.driver')==='file');
    $app->make('db')->connection()->getPdo();
    reportCheck('Database connection', true);
    foreach (['users','parts','login_events','part_usage'] as $table) {
        reportCheck($table, Illuminate\Support\Facades\Schema::hasTable($table));
    }
} catch (Throwable $e) {
    echo 'Stopped: '.get_class($e).' ('.basename($e->getFile()).':'.$e->getLine().')'.PHP_EOL;
    exit(1);
}
