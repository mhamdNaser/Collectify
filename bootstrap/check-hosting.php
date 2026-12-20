<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
require_once __DIR__.'/hosting-path.php';
$runtime = hostingRoot($root);
function reportCheck(string $name, bool $ok): void {
    echo $name.' '.($ok?'OK':'FAILED').PHP_EOL;
}
reportCheck('PHP 8.2+', PHP_VERSION_ID >= 80200);
echo 'Runtime: '.($runtime === $root ? 'repository' : 'private').PHP_EOL;
reportCheck('Root .htaccess', is_readable($root.'/.htaccess'));
reportCheck('Environment file', is_readable($runtime.'/.env'));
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
    reportCheck('Admin columns', Illuminate\Support\Facades\Schema::hasColumns('users',['is_admin','last_login_at','password']));
    reportCheck('Login history columns', Illuminate\Support\Facades\Schema::hasColumns('login_events',['email','channel','success','created_at']));
    if (Illuminate\Support\Facades\Schema::hasColumn('users','is_admin')) {
        $admins = Illuminate\Support\Facades\DB::table('users')->where('is_admin',true)->pluck('password');
        reportCheck('Admin exists', $admins->isNotEmpty());
        if ($admins->isNotEmpty()) {
            reportCheck('Admin password format', $admins->every(fn($hash)=>password_get_info((string)$hash)['algoName'] === (config('hashing.driver')==='argon'?'argon2i':config('hashing.driver'))));
        }
    }
    foreach (['users','parts','login_events','part_usage'] as $table) {
        reportCheck($table, Illuminate\Support\Facades\Schema::hasTable($table));
    }
} catch (Throwable $e) {
    echo 'Stopped: '.get_class($e).' ('.basename($e->getFile()).':'.$e->getLine().')'.PHP_EOL;
    exit(1);
}
