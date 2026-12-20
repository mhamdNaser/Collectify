@extends('layout')
@php
$en=session('lang')==='en';
$tabs=$en?['users'=>'Users','projects'=>'Projects','messages'=>'Inbox']:['users'=>'المستخدمون','projects'=>'المشاريع','messages'=>'الرسائل'];
$tabs+= $en?['parts'=>'Components','logins'=>'Login activity']:['parts'=>'القطع والاستخدام','logins'=>'سجل الدخول'];
$labels=$en?['Page views','Unique browsers','New users','Active accounts','Total users','Saved projects']:['مشاهدات الصفحات','المتصفحات الفريدة','حسابات جديدة','حسابات سجّلت الدخول','جميع المستخدمين','المشاريع المحفوظة'];
@endphp
@section('title',$en?'Overview':'لوحة الإدارة')
@section('content')
<section class="dash">
<div class="row"><h1>{{ $en?'Overview':'لوحة الإدارة' }}</h1><form method="post" action="/admin/logout">@csrf<button class="button">{{ $en?'Sign out':'خروج' }}</button></form></div>
<div class="tabs">@foreach([7,30,90] as $n)<a href="?days={{$n}}&tab={{$tab}}" class="{{ $days===$n?'on':'' }}">{{ $en?"Last $n days":"آخر $n أيام" }}</a>@endforeach</div>
<div class="kpis">@foreach($stats as $i=>$v)<div>{{ $labels[$i] }}<b>{{ number_format($v) }}</b></div>@endforeach</div>
<div class="charts">
<section><h2>{{ $en?'Daily views':'المشاهدات اليومية' }}</h2>
<div class="plot" dir="ltr">@foreach($series as $date=>$count)<div title="{{$date}} · {{$count}}" style="height:{{max(1,100*$count/max(1,max($series)))}}%"></div>@endforeach</div>
<div class="row" dir="ltr"><small>{{array_key_first($series)}}</small><small>{{array_key_last($series)}}</small></div></section>
@foreach($ranking as $key=>$list)
<section><h2>{{ $key==='page'?($en?'Top pages':'الصفحات الأكثر زيارة'):($en?'Referrers':'مصادر الزيارات') }}</h2>
@forelse($list as $label=>$value)<div class="row"><bdi>{{ $label }}</bdi><b>{{$value}}</b></div>@empty<p>{{ $en?'No data yet':'لا توجد بيانات بعد' }}</p>@endforelse</section>
@endforeach</div>
<p>{{ $en?'Views count consenting browsers only. Account activity includes registrations. The final two totals are all-time. Dates use UTC.':'المشاهدات للمتصفحات الموافقة على القياس فقط. الدخول يشمل التسجيل الجديد. آخر رقمين إجماليان لكل الفترات. التوقيت UTC.' }}</p>
<div class="tabs">@foreach($tabs as $id=>$name)<a class="{{ $id===$tab?'on':'' }}" href="?tab={{$id}}&days={{$days}}">{{ $name }}</a>@endforeach</div>
@if($tab==='parts')
@include('parts')
@endif
<form class="lookup"><input type="hidden" name="days" value="{{$days}}"><input type="hidden" name="tab" value="{{$tab}}"><input type="search" name="q" maxlength="100" value="{{$q}}" placeholder="{{ $en?'Search records':'ابحث في السجلات' }}"><button class="button">{{ $en?'Search':'بحث' }}</button></form>
<div class="table"><table><thead><tr>
@foreach(match($tab){'parts'=>$en?['Component','Model','Pins','Placements']:['القطعة','المحاكاة','الأطراف','مرات الإضافة'],'logins'=>$en?['Email','Channel','Result','Time (UTC)']:['البريد','المصدر','النتيجة','التوقيت UTC'],'users'=>$en?['Name','Email','Projects','Joined','Last login']:['الاسم','البريد','المشاريع','التسجيل','آخر دخول'],'projects'=>$en?['Project','Owner','Last edit','Design']:['المشروع','المالك','آخر تعديل','التصميم'],default=>$en?['Email','Message','Received']:['البريد','الرسالة','التاريخ']} as $title)<th>{{ $title }}</th>@endforeach
</tr></thead><tbody>
@forelse($rows as $row)<tr>
@if($tab==='parts')
@php($part=json_decode($row->definition))
<td><bdi style="border-inline-start:5px solid {{$part->color}};padding-inline-start:10px">{{$row->name}} · {{$part->symbol}}</bdi></td>
<td>{{$row->model}}</td>
<td><details><summary>{{count($part->pins)}}</summary>@foreach($part->pins as $pin)<div dir="ltr">{{$pin->label}} · {{$pin->role}} · {{$pin->side}}</div>@endforeach</details></td>
<td><strong>{{number_format($row->uses_count??0)}}</strong></td>
@elseif($tab==='logins')
<td>{{$row->email}}</td><td>{{$row->channel}}</td>
<td>{{$row->success?($en?'Success':'نجاح'):($en?'Failed':'فشل')}}</td><td dir="ltr">{{$row->created_at}}</td>
@elseif($tab==='users')<td>{{$row->name}} {{ $row->is_admin?'★':'' }}</td><td>{{$row->email}}</td><td>{{$row->projects_count}}</td><td>{{$row->created_at}}</td><td>{{$row->last_login_at??'—'}}</td>
@elseif($tab==='projects')<td>{{$row->name}}</td><td>{{$row->email}}</td><td>{{$row->updated_at}}</td><td><a href="/admin/projects/{{$row->id}}">{{ $en?'Download JSON':'تنزيل JSON' }}</a></td>
@else<td>{{$row->email}}</td><td>{{$row->message}}</td><td>{{$row->created_at}}</td>@endif
</tr>@empty<tr><td colspan="5">{{ $en?'No results':'لا توجد نتائج' }}</td></tr>@endforelse
</tbody></table></div>
<div class="row">@if($rows->previousPageUrl())<a href="{{$rows->previousPageUrl()}}">{{ $en?'Previous':'السابق' }}</a>@endif
@if($rows->nextPageUrl())<a href="{{$rows->nextPageUrl()}}">{{ $en?'Next':'التالي' }}</a>@endif</div>
</section>
@endsection
