<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ProjectController;
Route::prefix('api')->group(function(){
 Route::get('/session',[SessionController::class,'session'])->middleware('throttle:60,1,studio1');
 Route::post('/login',[SessionController::class,'login'])->middleware('throttle:8,1,studio2');
 Route::post('/register',[SessionController::class,'register'])->middleware('throttle:5,1,studio3');
 Route::middleware(['auth','throttle:90,1,studio4'])->group(function(){
  Route::post('/logout',[SessionController::class,'logout']);
  Route::get('/projects',[ProjectController::class,'index']);
  Route::post('/projects',[ProjectController::class,'store']);
  Route::get('/projects/{id}',[ProjectController::class,'show'])->whereNumber('id');
  Route::put('/projects/{id}',[ProjectController::class,'update'])->whereNumber('id');
  Route::delete('/projects/{id}',[ProjectController::class,'destroy'])->whereNumber('id');
 });
});
foreach (['home', 'about', 'guide', 'contact', 'privacy'] as $page) {
    Route::view($page === 'home' ? '/' : '/'.$page, 'site', ['page' => $page]);
}
foreach(['/contact','/api/contact'] as $contactPath)Route::post($contactPath, function (Illuminate\Http\Request $request) {
    $data = $request->validate([
        'email' => 'required|string|email|max:254',
        'message' => 'required|string|min:5|max:3000',
    ], [
        'email.*' => session('lang')==='en'?'Enter a valid email.': 'أدخل بريداً إلكترونياً صالحاً.',
        'message.*' => session('lang')==='en'?'Use 5 to 3000 characters.': 'اكتب رسالة من 5 إلى 3000 حرف.',
    ]);
    Illuminate\Support\Facades\DB::table('contact_messages')->insert(
        $data + ['created_at' => now(), 'updated_at' => now()]
    );
    if($request->expectsJson())return response()->noContent();
    return redirect('/contact')->with('sent', true);
})->middleware('throttle:5,1,studio5');
foreach(['/studio','/studio/index.html'] as $path){
 Route::get($path,fn()=>redirect()->away(config('studio.url')));
}
Route::get('/login',fn()=>response()->json(['message'=>'Unauthenticated.'],401))->name('login');
require __DIR__.'/management.php';
