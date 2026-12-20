<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PartController {
 public function index(){
  return DB::table('parts')->pluck('definition','code')->map(fn($json)=>json_decode($json));
 }

 public function store(Request $r){
  abort_unless($r->user()?->is_admin,403);
  $templates=DB::table('parts')->where('code','!=','breadboard')->whereColumn('model','code')->pluck('definition','code');
  $data=$r->validate([
   'name'=>'required|string|max:80','symbol'=>'required|string|max:10',
   'model'=>['required',Rule::in([...$templates->keys(),'custom'])],
   'color'=>'required|regex:/^#[a-f0-9]{6}$/i',
   'pins'=>'required|array|min:1|max:200',
   'pins.*.label'=>'required|string|max:20|distinct:strict',
   'pins.*.side'=>'required|in:left,right',
   'pins.*.role'=>'required|in:input,output,power,powerOut,ground,groundIn,passive'
  ]);
  $model=$data['model'];
  $part=$model==='custom'?(object)['category'=>'Discrete','defaults'=>(object)[],'w'=>164,'pins'=>[]]:json_decode($templates[$model]);
  if($model!=='custom' && count($part->pins)!==count($data['pins']))return back()->withErrors(['pins'=>'Invalid pin count']);
  foreach(array_values($data['pins']) as $i=>$pin){
   $original=$part->pins[$i]??null;
   $part->pins[$i]=['id'=>$original?->id??'P'.($i+1),'role'=>$original?->role??$pin['role'],
      'label'=>$pin['label'],'side'=>$pin['side']];
  }
  foreach(['name','symbol','color','model'] as $field)$part->$field=$data[$field];
  DB::table('parts')->insert(['code'=>'part_'.Str::uuid(),'model'=>$model,'name'=>$part->name,'definition'=>json_encode($part,JSON_THROW_ON_ERROR)]);
  return redirect('/admin?tab=parts')->with('added',$part->name);
 }

 public function usage(Request $r){
  $key=$r->validate(['code'=>'required|string|exists:parts,code']);
  $key['day']=today()->toDateString();
  DB::table('part_usage')->insertOrIgnore($key);
  DB::table('part_usage')->where($key)->increment('total');
  return response()->noContent();
 }
}
