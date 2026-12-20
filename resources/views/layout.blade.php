@php($en=session('lang')==='en')
<!doctype html>
<html lang="{{ $en?'en':'ar' }}" dir="{{ $en?'ltr':'rtl' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') | Collectify</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
@if(request()->is('admin*'))<meta name="robots" content="noindex,nofollow">@endif
<link rel="stylesheet" href="/site/site.css">
<link rel="stylesheet" href="/site/brand.css">
<script src="/site/preferences.js"></script>
</head>
<body data-page="{{ $page??'admin' }}">
<header><div class="wrap bar">
<a class="logo" dir="ltr" href="/"><svg width="38" height="38" viewBox="0 0 36 36"><rect width="36" height="36" rx="10" fill="#0a0f1c"/><g fill="none" stroke="#d4ba8b" stroke-width="2"><path d="M11 13h10v10h5M11 13v10"/><circle cx="11" cy="11" r="3"/><circle cx="11" cy="25" r="2"/><circle cx="27" cy="23" r="2"/></g></svg>Collectify</a>
<nav>
@foreach(['/'=>['الرئيسية','Home'],'/guide'=>['دليل البدء','Guide'],'/about'=>['عن الموقع','About'],'/contact'=>['تواصل معنا','Contact']] as $url=>$names)
<a href="{{ $url }}" @if(request()->getPathInfo()===$url) aria-current="page" @endif>{{ $names[(int)$en] }}</a>
@endforeach
@if(auth()->user()?->is_admin)<a href="/admin">{{ $en?'Admin':'الإدارة' }}</a>@endif
</nav>
<div class="tools">
<a href="/language/{{ $en?'ar':'en' }}?to={{ request()->getPathInfo() }}">{{ $en?'العربية':'English' }}</a>
<button class="theme" type="button" aria-label="{{ $en?'Toggle theme':'تغيير المظهر' }}" onclick="toggleTheme()"></button>
<a class="button" href="{{config('app.studio_url',env('STUDIO_URL','https://collectify.sbs/'))}}">{{ $en?'Open studio':'ابدأ الإنشاء' }} <span>↗</span></a>
</div></div></header>
<main class="wrap">@yield('content')</main>
<footer><div class="wrap">
<div class="footgrid"><div><a href="/" class="logo">Collectify</a><p>{{ $en?'A virtual electronics lab in your browser.':'مختبر إلكترونيات تفاعلي في متصفّحك.' }}</p><a href="mailto:info@collectify.sbs" dir="ltr">info@collectify.sbs</a></div>
<div><b>{{ $en?'Explore':'استكشف' }}</b><a href="{{config('app.studio_url',env('STUDIO_URL','https://collectify.sbs/'))}}">{{ $en?'Circuit studio':'مختبر الدارات' }}</a><a href="/guide">{{ $en?'Getting started':'دليل البدء' }}</a></div>
<div><b>{{ $en?'Information':'معلومات' }}</b><a href="/about">{{ $en?'About us':'عن الموقع' }}</a><a href="/contact">{{ $en?'Contact':'تواصل معنا' }}</a></div>
</div>
<div class="row"><b dir="ltr">© {{ date('Y') }} Collectify</b><a href="/privacy">{{ $en?'Privacy':'الخصوصية' }}</a>
@unless(request()->is('admin*'))<button onclick="analyticsSettings()">{{ $en?'Analytics settings':'إعدادات التحليلات' }}</button>@endunless
</div></div></footer>
</body></html>
