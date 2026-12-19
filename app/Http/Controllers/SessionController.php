<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class SessionController {
 public function session(Request $r){return response()->json(['user'=>$r->user()?->only('id','name','email','is_admin'),'csrf'=>csrf_token()])->header('Cache-Control','no-store');}
 public function register(Request $r){
  $data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:254|unique:users,email','password'=>'required|string|min:8|max:72']);
  if(strtolower(trim($data['email']))==='info@collectify.sbs')throw ValidationException::withMessages(['email'=>'Address unavailable.']);
  $user=User::create($data);Auth::login($user);$r->session()->regenerate();$r->user()->forceFill(['last_login_at'=>now()])->save();return $this->session($r);
 }
 public function login(Request $r){
  $data=$r->validate(['email'=>'required|email|max:254','password'=>'required|string|max:72']);
  if(!Auth::attempt($data))throw ValidationException::withMessages(['email'=>'Invalid email or password.']);
  $r->session()->regenerate();$r->user()->forceFill(['last_login_at'=>now()])->save();return $this->session($r);
 }
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return $this->session($r);}
}
