@php
$pages=['home'=>'الرئيسية','guide'=>'دليل البدء','about'=>'عن الموقع','contact'=>'تواصل معنا','privacy'=>'الخصوصية'];
@endphp
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $page==='home'?'مختبر الدارات الإلكترونية':$pages[$page] }} | Collectify</title>
<meta name="description" content="صمّم دارات إلكترونية مباشرة في المتصفح، وصِل القطع وجرّب المحاكاة وافحص الجهد والتيار مع Collectify.">
<link rel="stylesheet" href="/site/site.css">
</head>
<body>
<header><div class="wrap bar">
<a class="logo" dir="ltr" href="/"><svg width="36" height="36" viewBox="0 0 36 36"><rect width="36" height="36" rx="10" fill="#0a0f1c"/><g fill="none" stroke="#d4ba8b" stroke-width="2"><path d="M11 13h10v10h5M11 13v10"/><circle cx="11" cy="11" r="3"/><circle cx="11" cy="25" r="2"/><circle cx="27" cy="23" r="2"/></g></svg>Collectify</a>
<nav>@foreach($pages as $id=>$name)
@if($id!=='privacy')<a href="{{ $id==='home'?'/':'/'.$id }}" @if($id===$page) aria-current="page" @endif>{{ $name }}</a>@endif
@endforeach</nav>
<a class="button" href="/studio/index.html">ابدأ الإنشاء <span>↖</span></a>
</div></header>
<main class="wrap">
@if($page==='home')
<section class="hero">
<div><div class="tag">مختبر إلكترونيات تفاعلي</div>
<h1>صمّم دارتك.<br><em>وشوف كيف بتشتغل.</em></h1>
<p>جرّب توصيل القطع الإلكترونية في مساحة ثلاثية الأبعاد. غيّر القيم وراقب الجهد والتيار واكتشف أخطاء التوصيل مباشرة من متصفّحك.</p>
<div class="actions"><a class="button" href="/studio/index.html">أنشئ دارة الآن <span>←</span></a><a href="/guide">كيف أبدأ؟</a></div>
<small>ابدأ مجاناً من دون تسجيل حساب أو تثبيت برامج.</small></div>
<div class="demo">
<div class="row"><b>تجربة سريعة</b><span class="live">● &nbsp; محاكاة مباشرة</span></div>
<svg viewBox="0 0 500 285" role="img" aria-label="دارة بطارية ومقاومة وصمام ضوئي متصلة على التوالي">
<defs>
<linearGradient id="metal" x2="0" y2="1"><stop stop-color="#8995a5"/><stop offset=".35" stop-color="#fff"/><stop offset="1" stop-color="#576279"/></linearGradient>
<linearGradient id="case" x2="1" y2="0"><stop stop-color="#121923"/><stop offset=".35" stop-color="#45505e"/><stop offset=".85" stop-color="#162030"/><stop offset="1" stop-color="#0c1019"/></linearGradient>
<linearGradient id="body" x2="0" y2="1"><stop stop-color="#d3a25b"/><stop offset=".32" stop-color="#ffe7b7"/><stop offset="1" stop-color="#ae7837"/></linearGradient>
<radialGradient id="lens" cx=".35" cy=".3" r=".75"><stop stop-color="#fff4da"/><stop offset=".32" stop-color="#ff7760"/><stop offset=".8" stop-color="#ff2d18"/><stop offset="1" stop-color="#a51311"/></radialGradient>
<radialGradient id="light"><stop stop-color="#ff4a22" stop-opacity=".8"/><stop offset="1" stop-color="#ff381b" stop-opacity="0"/></radialGradient>
</defs>
<g fill="none" stroke-width="7" stroke-linecap="round"><path stroke="#e54739" d="M94 106V83Q94 58 120 58H183M311 58H361Q389 58 389 89V190"/><path stroke="#687588" d="M133 106V81Q133 75 153 75H162Q181 75 181 94V232Q181 251 200 251H394Q420 251 420 225V190"/></g>
<g fill="url(#metal)"><rect x="85" y="95" width="18" height="16"/><rect x="122" y="95" width="22" height="16"/><rect x="171" y="54" width="150" height="8"/></g>
<rect x="69" y="106" width="89" height="156" rx="11" fill="url(#case)"/><path fill="url(#body)" d="M69 151v-34q0-11 11-11h67q11 0 11 11v34Z"/>
<g text-anchor="middle" font-family="monospace" font-weight="bold"><text x="113" y="136" direction="ltr" fill="#322416" font-size="21">+  −</text><text x="113" y="208" fill="white" font-size="27" direction="ltr">5 V</text>
<text x="246" y="23" id="ohm" direction="ltr" fill="#ebd5a6" font-size="16">330 Ω</text></g>
<path fill="url(#body)" d="M193 45Q193 34 210 37L228 41H267L285 37Q302 35 302 46V70Q302 81 285 79L267 75H228L210 79Q193 81 193 70Z"/>
<path id="bands" stroke="#eb761e" stroke-width="8" d="M213 38V78M232 41V75"/><path stroke="#663319" stroke-width="8" d="M253 41V75"/><path stroke="#bc932d" stroke-width="6" d="M285 37V79"/>
<circle id="glow" cx="405" cy="149" r="94" fill="url(#light)"/>
<path d="M389 191V160M420 191V160" stroke="#ddd" stroke-width="6"/>
<path fill="#781512" d="M373 171V135a32 32 0 0 1 64 0v36Z"/>
<path id="bulb" fill="url(#lens)" d="M373 171V135a32 32 0 0 1 64 0v36Z"/>
<rect x="367" y="166" width="76" height="12" rx="5" fill="#db3426"/>
<path stroke="#ffe1cb" stroke-width="5" stroke-linecap="round" fill="none" d="M383 136Q383 121 396 116"/>
</svg>
<div class="row"><label for="res">غيّر المقاومة</label><output id="amps" dir="ltr">8.7 mA</output></div>
<input type="range" id="res" min="0" max="4" value="1" step="1" dir="ltr">
<div class="row limits" dir="ltr"><span>220 Ω</span><span>990 Ω</span></div>
</div>
</section>
<section class="features">
<article><i>01</i><h2>اختر القطع</h2><p>اختر من بين 24 نوعاً من القطع، من المقاومة البسيطة إلى لوحة Arduino Uno.</p></article>
<article><i>02</i><h2>صِل الأطراف</h2><p>اسحب السلك بين طرفين، وقرّب المشهد أو غيّر زاوية الرؤية لتفحص التوصيلات.</p></article>
<article><i>03</i><h2>اختبر واحفظ</h2><p>شغّل المحاكاة وراجع التنبيهات، ثم سجّل الدخول لحفظ دارتك أو تصدير نسخة JSON.</p></article>
</section>
<script>
const slider=document.querySelector('#res')
slider.oninput=()=>{
 const i=+slider.value,r=[220,330,440,660,990][i]
 document.querySelector('#ohm').textContent=r+' Ω'
 slider.setAttribute('aria-valuetext',r+' أوم')
 document.querySelector('#amps').textContent=(3000/(r+15)).toFixed(1)+' mA'
 document.querySelector('#glow').style.opacity=235/(r+15)
 document.querySelector('#bulb').style.opacity=.17+190/(r+15)
 document.querySelector('#bands').setAttribute('stroke',['#cb251a','#eb761e','#f4c921','#2557c5','#fafafa'][i])
}
slider.oninput()
</script>
@else
<section class="page">
<div class="tag">Collectify</div><h1>{{ $pages[$page] }}</h1>
@if($page==='guide')
<h2>١. افتح مثالاً جاهزاً</h2><p>من المختبر، افتح «المشاريع» واختر مثال المؤشّر الذي يعمل بحسّاس. صدّر دارتك الحالية أولاً إذا بدك تحتفظ بنسخة منها.</p>
<h2>٢. جرّب التوصيل</h2><p>للبدء من الصفر اختر دارة جديدة. أضف مصدر جهد ومقاومة وصمام LED. صِل V+ بالطرف A للمقاومة، والطرف B بالطرف A للصمام، ثم K بالطرف GND للمصدر.</p>
<h2>٣. راقب النتيجة</h2><p>اضبط المصدر على 5 فولت والمقاومة على 330 أوم. شغّل المحاكاة وحدّد الصمام. مع القيم الافتراضية، ستقرأ قرابة 8.7 ميلي أمبير. جرّب رفع المقاومة وراقب تغيّر التيار.</p>
<h2>٤. احفظ عملك</h2><p>سجّل الدخول للحفظ في حسابك أو لتنزيل نسخة JSON عبر «تصدير». إذا كنت زائراً، ستفقد التغييرات عند إعادة تحميل الصفحة.</p>
@elseif($page==='about')
<p>Collectify مختبر إلكترونيات تعليمي يتيح لك تجربة دارة قبل تركيبها. يمكنك العمل بمخطّط ثنائي الأبعاد أو مشاهدة القطع والأسلاك بمجسّمات ثلاثية الأبعاد.</p>
<h2>ماذا تحاكي الدارة؟</h2><p>يحسب المختبر الجهد والتيار بنموذج مبسّط، ويحاكي إشارات رقمية وشحن المكثّفات. توضّح لوحة التشخيص مشكلات مثل تعارض مصادر الجهد أو تجاوز تيار الصمام.</p>
<h2>حدود المحاكاة</h2><p>نماذج المعالج والذاكرة والأردوينو تعليمية. لا تنفّذ برامج Arduino ولا تحسب الحرارة أو سلوك جميع القطع الفعلية بدقة.</p>
@elseif($page==='privacy')
<h2>على جهازك</h2><p>يحتفظ المتصفح باللغة المختارة في التخزين المحلي. لا تُحفظ دارات الزائر تلقائياً.</p>
<h2>الحساب والمشاريع</h2><p>عند التسجيل نخزّن الاسم والبريد وبصمة كلمة المرور. عند الحفظ بحسابك تُخزّن أسماء المشاريع وتصاميمها على الخادم. نستخدم ملفات تعريف الارتباط لإدارة الجلسة وحماية النماذج.</p>
<h2>رسائل التواصل</h2><p>نحفظ عنوان البريد ونص الرسالة وتاريخها لمتابعة طلبك. لا ترسل كلمات مرور أو مفاتيح سرية. للاستفسار عن بياناتك أو طلب حذفها استخدم <a href="/contact">نموذج التواصل</a>.</p>
@elseif($page==='contact')
<p>عندك اقتراح أو واجهتك مشكلة في المختبر؟ اكتب لنا الخطوات اللي جرّبتها واسم المتصفّح من دون إرسال كلمات مرور.</p>
@if(session('sent'))<p class="success" role="status">وصلتنا رسالتك، شكراً لتواصلك معنا.</p>@endif
<form method="post" action="/contact">
@csrf
<label>البريد الإلكتروني<input name="email" type="email" autocomplete="email" dir="ltr" required maxlength="254" value="{{ old('email') }}"></label>
@error('email')<strong>{{ $message }}</strong>@enderror
<label>الرسالة<textarea name="message" dir="auto" required minlength="5" maxlength="3000" rows="6">{{ old('message') }}</textarea></label>
@error('message')<strong>{{ $message }}</strong>@enderror
<p>نحفظ بريدك ورسالتك لمتابعة طلبك. <a href="/privacy">تفاصيل الخصوصية</a></p>
<button class="button">إرسال الرسالة ←</button>
</form>
@endif
@if($page!=='contact')<a class="button" href="/studio/index.html">افتح المختبر ←</a>@endif
</section>
@endif
</main>
<footer><div class="wrap row"><b dir="ltr">© {{ date('Y') }} Collectify</b><a href="/about">عن الموقع</a><a href="/contact">تواصل معنا</a><a href="/privacy">الخصوصية</a></div></footer>
</body></html>
