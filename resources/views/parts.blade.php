<style>
.builder{padding:20px;border:1px solid #8996ab66;border-radius:18px;margin-block:18px}
.builder summary,td summary{cursor:pointer;font-weight:bold}
.builder form,.pinrow{display:flex;flex-wrap:wrap;align-items:end;gap:12px;margin-block:15px}
.builder label{display:grid;gap:6px;flex:auto}
.builder input,.builder select,.builder button{padding:9px;border:1px solid #8695a875;border-radius:9px;font:inherit}
.builder input[type=color]{height:44px;width:100%}
#pins{width:100%;max-height:340px;overflow:auto}
.pinrow>*{flex:1;min-width:90px}
</style>
@if(session('added'))<p role="status">✓ {{session('added')}}</p>@endif
<p>{{$en?'Placements from consenting browsers in the selected period.':'يُحسب كل وضع لقطعة على اللوحة خلال الفترة المختارة لدى من وافقوا على الإحصاءات.'}}</p>
<details class="builder" @if($errors->any()) open @endif>
<summary>＋ {{$en?'New component':'إضافة قطعة'}}</summary>
@foreach($errors->all() as $message)<p role="alert">{{$message}}</p>@endforeach
<form method="post" action="/admin/parts" id="builder">
@csrf
<label>{{$en?'Name':'الاسم'}}<input required maxlength="80" name="name" value="{{old('name')}}"></label>
<label>{{$en?'Symbol':'الرمز'}}<input required maxlength="10" name="symbol" value="{{old('symbol')}}"></label>
<label>{{$en?'Color':'اللون'}}<input type="color" name="color" value="{{old('color','#287d86')}}"></label>
<label>{{$en?'Simulation model':'سلوك المحاكاة'}}<select id="model" name="model">
<option value="custom">{{$en?'Connector (no internal logic)':'موصّل بأطراف مستقلة دون منطق داخلي'}}</option>
@foreach($templates as $key=>$template)<option value="{{$key}}" @selected(old('model')===$key)>{{$template->name}}</option>@endforeach
</select></label>
<p>{{$en?'Models fix the pin functions. You can change labels and sides.':'النموذج يحدد وظيفة كل طرف. يمكنك تعديل التسميات والجهات، أو اختيار موصّل لتحديد الأطراف بحرية.'}}</p>
<div id="pins" dir="ltr"></div>
<button id="more" type="button">＋ {{$en?'Pin':'طرف'}}</button>
<button class="button">{{$en?'Save component':'حفظ القطعة'}}</button>
</form></details>
<script>
(()=>{
 const models={{\Illuminate\Support\Js::from($templates)}},oldPins={{\Illuminate\Support\Js::from(old('pins'))}}
 const model=document.querySelector('#model'),pins=document.querySelector('#pins'),more=document.querySelector('#more')
 let index=0
 function add(pin={}){
  const row=document.createElement('div'), prefix='pins['+(index++)+']'
  row.className='pinrow'
  function field(key,options){
   const el=document.createElement(options?'select':'input')
   el.name=prefix+'['+key+']'
   el.setAttribute('aria-label',key)
   if(options)options.forEach(v=>el.add(new Option(v,v)))
   else {el.required=true;el.maxLength=20;el.placeholder='Pin label'}
   if(pin[key])el.value=pin[key]
   row.append(el)
  }
  field('label')
  field('role',model.value==='custom'?['passive','input','output','power','ground','powerOut','groundIn']:[pin.role])
  field('side',['left','right'])
  if(model.value==='custom'){
   const remove=document.createElement('button')
   remove.type='button';remove.textContent='×';remove.onclick=()=>row.remove();row.append(remove)
  }
  pins.append(row)
 }
 function reset(saved){
  pins.replaceChildren();index=0;more.hidden=model.value!=='custom'
  Object.values(saved||models[model.value]?.pins||[{label:'A'},{label:'B',side:'right'}]).forEach(add)
 }
 model.onchange=()=>reset();more.onclick=()=>add();reset(oldPins)
})()
</script>
