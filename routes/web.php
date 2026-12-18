<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ProjectController;
Route::prefix('api')->group(function(){
 Route::get('/session',[SessionController::class,'session'])->middleware('throttle:60,1');
 Route::post('/login',[SessionController::class,'login'])->middleware('throttle:8,1');
 Route::post('/register',[SessionController::class,'register'])->middleware('throttle:5,1');
 Route::middleware(['auth','throttle:90,1'])->group(function(){
  Route::post('/logout',[SessionController::class,'logout']);
  Route::get('/projects',[ProjectController::class,'index']);
  Route::post('/projects',[ProjectController::class,'store']);
  Route::get('/projects/{id}',[ProjectController::class,'show'])->whereNumber('id');
  Route::put('/projects/{id}',[ProjectController::class,'update'])->whereNumber('id');
  Route::delete('/projects/{id}',[ProjectController::class,'destroy'])->whereNumber('id');
 });
});
Route::get('/',function(){return redirect('/studio/index.html');});
Route::get('/studio',function(){return redirect('/studio/index.html');});
Route::get('/login',fn()=>response()->json(['message'=>'Unauthenticated.'],401))->name('login');
