<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class ProjectController {
 private function data(Request $r):array {
  if(strlen($r->getContent())>1000000)abort(413,'Project exceeds 1 MB.');
  $data=$r->validate([
   'name'=>'required|string|max:100','design'=>'required|array:name,components,wires','design.name'=>'required|string|max:100',
   'design.components'=>'present|array|max:150','design.components.*'=>'array:id,type,label,x,y,params',
   'design.components.*.id'=>'required|string|max:100|distinct','design.components.*.type'=>'required|string|exists:parts,code',
   'design.components.*.label'=>'present|string|max:80','design.components.*.x'=>'required|numeric|min:0|max:3000','design.components.*.y'=>'required|numeric|min:0|max:2000',
   'design.components.*.params'=>'present|array|max:20','design.wires'=>'present|array|max:450','design.wires.*'=>'array:id,a,b','design.wires.*.id'=>'required|string|max:100|distinct',
   'design.wires.*.a'=>'required|array:component,pin','design.wires.*.b'=>'required|array:component,pin','design.wires.*.a.component'=>'required|string|max:100','design.wires.*.b.component'=>'required|string|max:100','design.wires.*.a.pin'=>'required|string|max:20','design.wires.*.b.pin'=>'required|string|max:20'
  ]);
  $pins=[];
  foreach(\Illuminate\Support\Facades\DB::table('parts')->get() as $part)
   $pins[$part->code]=array_column(json_decode($part->definition,true)['pins'],'id');
  $lookup=[];foreach($data['design']['components'] as $c){$lookup[$c['id']]=$pins[$c['type']];foreach($c['params'] as $v)if(!is_scalar($v)||is_string($v)&&strlen($v)>80)throw ValidationException::withMessages(['design'=>'Invalid component parameter.']);}
  foreach($data['design']['wires'] as $w)foreach(['a','b'] as $end){$p=$w[$end];if(!isset($lookup[$p['component']])||!in_array($p['pin'],$lookup[$p['component']],true))throw ValidationException::withMessages(['design'=>'Invalid wire endpoint.']);}
  return $data;
 }
 public function index(Request $r){return response()->json(['projects'=>$r->user()->projects()->latest('updated_at')->limit(200)->get(['id','name','updated_at'])]);}
 public function store(Request $r){if($r->user()->projects()->count()>=200)abort(422,'Project limit reached.');return response()->json(['project'=>$r->user()->projects()->create($this->data($r))],201);}
 public function show(Request $r,int $id){return response()->json(['project'=>$r->user()->projects()->findOrFail($id)]);}
 public function update(Request $r,int $id){$p=$r->user()->projects()->findOrFail($id);$p->update($this->data($r));return response()->json(['project'=>$p]);}
 public function destroy(Request $r,int $id){$r->user()->projects()->findOrFail($id)->delete();return response()->json(['deleted'=>true]);}
}
