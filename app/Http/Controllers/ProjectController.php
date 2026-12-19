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
   'design.components.*.id'=>'required|string|max:100|distinct','design.components.*.type'=>'required|string|in:uno,battery,motor,chip8,capacitor,tactile,pnp,timer555,power,ground,breadboard,mcu,cpu,ram,rom,resistor,led,transistor,mosfet,switch,sensor,and,not,meter',
   'design.components.*.label'=>'present|string|max:80','design.components.*.x'=>'required|numeric|min:0|max:3000','design.components.*.y'=>'required|numeric|min:0|max:2000',
   'design.components.*.params'=>'present|array|max:20','design.wires'=>'present|array|max:450','design.wires.*'=>'array:id,a,b','design.wires.*.id'=>'required|string|max:100|distinct',
   'design.wires.*.a'=>'required|array:component,pin','design.wires.*.b'=>'required|array:component,pin','design.wires.*.a.component'=>'required|string|max:100','design.wires.*.b.component'=>'required|string|max:100','design.wires.*.a.pin'=>'required|string|max:20','design.wires.*.b.pin'=>'required|string|max:20'
  ]);
  $pins=['uno'=>["5V","GND","3V3","VIN","A0","A1","A2","A3","A4","A5","D0","D1","D2","D3","D4","D5","D6","D7","D8","D9","D10","D11","D12","D13"],'motor'=>['+','-'],'battery'=>['+','-'],'chip8'=>['1','2','3','GND','VCC','7','6','5'],'capacitor'=>['A','B'],'pnp'=>['B','E','C'],'tactile'=>['A','B'],'timer555'=>['GND','TRIG','OUT','RST','VCC','DIS','THR','CTRL'],'power'=>['V+','GND'],'ground'=>['GND'],'breadboard'=>['V1','G1','A1','B1','V2','G2','A2','B2'],'mcu'=>['VCC','GND','IN','OUT','CLK','ADC'],'cpu'=>['VCC','GND','IN','DATA','CLK','WE','ADDR'],'ram'=>['VCC','GND','DIN','CLK','WE','ADDR','DOUT'],'rom'=>['VCC','GND','ADDR','DOUT'],'resistor'=>['A','B'],'led'=>['A','K'],'transistor'=>['B','E','C'],'mosfet'=>['G','S','D'],'switch'=>['A','B'],'sensor'=>['VCC','GND','OUT'],'and'=>['VCC','GND','A','B','Y'],'not'=>['VCC','GND','A','Y'],'meter'=>['+','-']];
  for($row=0;$row<12;$row++)for($col=0;$col<16;$col++)$pins['breadboard'][]='H'.$row.'_'.$col;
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
