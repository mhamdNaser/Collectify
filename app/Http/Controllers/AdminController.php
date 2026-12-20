<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController {
 public function login(Request $r){
  $credentials=$r->validate(['email'=>'required|email|max:254','password'=>'required|string|max:72']);
  if(!Auth::attempt($credentials+['is_admin'=>true])){
   return back()->with('failed',true);
  }
  $r->session()->regenerate();
  $r->user()->forceFill(['last_login_at'=>now()])->save();
  return redirect('/admin');
 }

 public function index(Request $r){
  if(!$r->user())return response()->view('admin-login')->header('Cache-Control','private, no-store');
  abort_unless($r->user()->is_admin,403);
  $days=in_array($r->integer('days'),[7,30,90])?$r->integer('days'):30;
  $from=now()->startOfDay()->subDays($days-1);
  $views=DB::table('site_views')->where('visited_at','>=',$from);
  $daily=(clone $views)->selectRaw('DATE(visited_at) as day, COUNT(*) as total')->groupBy('day')->pluck('total','day');
  $series=[];
  for($i=0;$i<$days;$i++){
   $key=$from->copy()->addDays($i)->toDateString();
   $series[$key]=$daily[$key]??0;
  }
  $stats=[array_sum($series),(clone $views)->distinct()->count('visitor'),User::where('created_at','>=',$from)->count(),User::where('last_login_at','>=',$from)->count(),User::count(),Project::count()];
  $ranking=[];
  foreach(['page','source'] as $field){
   $ranking[$field]=(clone $views)->selectRaw("$field, COUNT(*) as total")->groupBy($field)->orderByDesc('total')->limit(8)->pluck('total',$field);
  }
  $tab=in_array($r->query('tab'),['users','projects','messages','parts','logins'])?$r->query('tab'):'users';
  $q=mb_substr(trim((string)$r->string('q')),0,100);
  $templates=$tab==='parts'?DB::table('parts')->where('code','!=','breadboard')->whereColumn('code','model')->pluck('definition','code')->map(fn($d)=>json_decode($d)):[];
  $usage=DB::table('part_usage')->where('day','>=',$from->toDateString())->selectRaw('code,sum(total) as uses_count')->groupBy('code');
  $query=match($tab){
   'parts'=>DB::table('parts')->leftJoinSub($usage,'counts','parts.code','=','counts.code')->select('parts.*','uses_count')->orderByDesc('uses_count')->orderBy('name')->orderBy('parts.code'),
   'logins'=>DB::table('login_events')->where('created_at','>=',$from)->orderByDesc('id'),
   'users'=>User::select('id','name','email','last_login_at','created_at','is_admin')->withCount('projects')->latest(),
   'projects'=>Project::join('users','users.id','=','projects.user_id')->select('projects.id','projects.name','projects.updated_at','users.email')->orderByDesc('projects.updated_at'),
   'messages'=>DB::table('contact_messages')->latest()
  };
  if($q!==''){
   $query->where(function($s)use($q,$tab){
    if($tab==='parts')return $s->where('name','like',"%$q%")->orWhere('model','like',"%$q%");
    $s->where('email','like',"%$q%")->orWhere(match($tab){'logins'=>'channel','projects'=>'projects.name','users'=>'name','messages'=>'message'},'like',"%$q%");
   });
  }
  $rows=$query->simplePaginate(15)->withQueryString();
  return response()->view('admin',compact('templates','series','stats','ranking','tab','q','days','rows'))->header('Cache-Control','private, no-store');
 }

 public function project(Request $r,int $id){
  abort_unless($r->user()?->is_admin,403);
  $project=Project::findOrFail($id);
  return response()->json($project->design)->header('Content-Disposition','attachment; filename="project-'.$id.'.json"')->header('Cache-Control','private, no-store');
 }
}
