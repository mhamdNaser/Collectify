@extends('layout')
@php($en=session('lang')==='en')
@section('title',$en?'Admin sign in':'دخول الإدارة')
@section('content')
<section class="page" style="max-width:460px">
<h1>{{ $en?'Admin sign in':'دخول الإدارة' }}</h1>
<form action="/admin/login" method="post">@csrf
@if(session('failed')||$errors->any())<strong role="alert">{{ $en?'Sign-in failed.':'تعذّر تسجيل الدخول.' }}</strong>@endif
<label>{{ $en?'Email':'البريد الإلكتروني' }}<input type="email" name="email" required autocomplete="username" dir="ltr"></label>
<label>{{ $en?'Password':'كلمة المرور' }}<input type="password" autocomplete="current-password" name="password" required dir="ltr"></label>
<button class="button">{{ $en?'Sign in':'تسجيل الدخول' }}</button>
</form></section>
@endsection
