<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/admin',[AdminController::class,'index']);
Route::post('/admin/login',[AdminController::class,'login'])->middleware('throttle:5,1,site1');
Route::get('/admin/projects/{id}',[AdminController::class,'project'])->whereNumber('id');
Route::post('/admin/logout',function(Request $r){
 Auth::logout();
 $r->session()->invalidate();
 $r->session()->regenerateToken();
 return redirect('/admin');
});
Route::get('/language/{lang}',function(Request $r,string $lang){
 $r->session()->put('lang',$lang);
 $target=$r->query('to');
 return redirect(in_array($target,['/','/contact','/about','/privacy','/guide','/admin'],true)?$target:'/');
})->whereIn('lang',['en','ar']);
Route::post('/api/visit',function(Request $r){
 $data=$r->validate(['page'=>'required|in:home,guide,about,privacy,contact,studio','source'=>'nullable|string|max:120|regex:/^[a-z0-9.-]+$/i','visitor'=>'required|uuid']);
 DB::table('site_views')->insert(['page'=>$data['page'],'source'=>$data['source']??'direct','visitor'=>hash_hmac('sha256',$data['visitor'],config('app.key')),'visited_at'=>now()]);
 return response()->noContent();
})->middleware('throttle:30,1,site2');

use App\Http\Controllers\PartController;
Route::get('/api/parts',[PartController::class,'index']);
Route::post('/api/usage',[PartController::class,'usage'])->middleware('throttle:120,1,usage');
Route::post('/admin/parts',[PartController::class,'store']);
