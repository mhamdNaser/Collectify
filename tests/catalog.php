<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\PartController;
use App\Http\Controllers\AdminController;

require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:','session.driver'=>'array']);
function check($ok){if(!$ok)throw new RuntimeException('Check failed at '.debug_backtrace()[0]['line']);}
check(Artisan::call('migrate',['--force'=>true])===0);
$parts=new PartController;
check($parts->index()->count()===24);
$user=new User;
$r=Request::create('/admin/parts','POST',['name'=>'Test','symbol'=>'R2','model'=>'resistor','color'=>'#224466',
 'pins'=>[['label'=>'X','role'=>'input','side'=>'left'],['label'=>'Y','role'=>'output','side'=>'right']]]);
$r->setUserResolver(fn()=>$user);
try{$parts->store($r);check(false);}catch(Symfony\Component\HttpKernel\Exception\HttpException $e){check($e->getStatusCode()===403);}
$user->is_admin=true;
$parts->store($r);
$code=DB::table('parts')->where('name','Test')->value('code');
check($parts->index()[$code]->pins[0]->id==='A');
$parts->usage(Request::create('/api/usage','POST',compact('code')));
check(DB::table('part_usage')->value('total')===1);
app()->instance('request',Request::create('/api/login','POST'));
event(new Illuminate\Auth\Events\Failed('web',null,['email'=>'test@example.test']));
check(DB::table('login_events')->count()===1);
view()->share('errors',new Illuminate\Support\ViewErrorBag);
foreach([null,new User] as $visitor){
 $request=Request::create('/admin');
 $request->setUserResolver(fn()=>$visitor);
 $login=(new AdminController)->index($request);
 check(str_contains($login->getContent(),'action="/admin/login"'));
 check(!str_contains($login->getContent(),'class="dash"'));
 check($login->headers->hasCacheControlDirective('no-store'));
}
foreach(['parts','logins'] as $tab){
 $r=Request::create('/admin','GET',compact('tab'));
 $r->setUserResolver(fn()=>$user);
 $html=(new AdminController)->index($r)->getContent();
 check(str_contains($html,$tab==='parts'?'R2':'test@example.test'));
}
$user->name='Tester';
$user->email='admin@example.test';
$user->password=bin2hex(random_bytes(16));
$user->save();
$part=['id'=>'id1','type'=>$code,'params'=>['ohms'=>330],'x'=>0,'y'=>0,'label'=>'R'];
$payload=['name'=>'Demo','design'=>['name'=>'Demo','components'=>[$part],'wires'=>[]]];
$r=Request::create('/api/projects','POST',$payload);
$r->setUserResolver(fn()=>$user);
$response=(new App\Http\Controllers\ProjectController)->store($r);
check($response->status()===201);
echo "Catalog checks passed\n";
