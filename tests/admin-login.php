<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
 'session.driver'=>'array','cache.default'=>'array','app.debug'=>false,'logging.default'=>'null']);
$app->instance('env','testing');
if(Artisan::call('migrate',['--force'=>true])!==0)exit(1);
$password=bin2hex(random_bytes(16));
$user=new User(['email'=>'admin@example.test','name'=>'Test','password'=>$password]);
$user->is_admin=true;
$user->save();
$kernel=$app->make(Illuminate\Contracts\Http\Kernel::class);
foreach([false,true] as $missing){
 if($missing)DB::statement('DROP TABLE login_events');
 Auth::forgetGuards();
 $app['session']->flush();
 $req=Request::create('/admin/login','POST',['email'=>$user->email,'password'=>$password]);
 $response=$kernel->handle($req);
 echo ($missing?'Missing log table':'Full schema').' '.$response->status().PHP_EOL;
 if(!$response->isRedirect(url('/admin'))||!Auth::check())exit(1);
 if(!$missing && DB::table('login_events')->where('success',true)->count()!==1)exit(1);
 Auth::forgetGuards();
 $app['session']->flush();
 $bad=Request::create('/admin/login','POST',['email'=>$user->email,'password'=>'invalid']);
 $bad->headers->set('referer',url('/admin'));
 $denied=$kernel->handle($bad);
 if(!$denied->isRedirect()||Auth::check()||!$bad->session()->get('failed'))exit(1);
 echo "Invalid password rejected".PHP_EOL;
}
