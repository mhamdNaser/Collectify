@extends('layout')
@php
$en=session('lang')==='en';
$pages=$en?['home'=>'Virtual electronics lab','about'=>'About','guide'=>'Getting started','privacy'=>'Privacy','contact'=>'Contact']:['home'=>'مختبر الدارات الإلكترونية','about'=>'عن الموقع','guide'=>'دليل البدء','privacy'=>'الخصوصية','contact'=>'تواصل معنا'];
@endphp
@section('title',$pages[$page])
@section('content')

@if($page==='home')
<section class="hero">
<div><div class="tag">{{ $en?'Interactive electronics lab':'مختبر إلكترونيات تفاعلي' }}</div>
<h1>{{ $en?'Design a circuit.':'صمّم دارتك.' }}<br><em>{{ $en?'See it work.':'وشوف كيف بتشتغل.' }}</em></h1>
<p>{{ $en?'Connect components in 3D. Adjust values, measure voltage and current, and spot wiring issues as you build.':'جرّب توصيل القطع الإلكترونية في مساحة ثلاثية الأبعاد. غيّر القيم وراقب الجهد والتيار واكتشف أخطاء التوصيل مباشرة من متصفّحك.' }}</p>
<div class="actions"><a class="button" href="{{config('app.studio_url',env('STUDIO_URL','https://collectify.sbs/'))}}">{{ $en?'Start building':'أنشئ دارة الآن ' }}<span>←</span></a><a href="/guide">{{ $en?'How it works':'كيف أبدأ؟' }}</a></div>
<small>{{ $en?'Start free. No account or installation required.':'ابدأ مجاناً من دون تسجيل حساب أو تثبيت برامج.' }}</small></div>
<div class="demo">
<div class="row"><b>{{ $en?'Try it now':'تجربة سريعة' }}</b><span class="live">{{ $en?'● Live simulation':'●   محاكاة مباشرة' }}</span></div>
<svg viewBox="0 0 500 285" role="img" aria-label="{{ $en?'LED circuit':'دارة الصمام الضوئي' }}">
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
<div class="row"><label for="res">{{ $en?'Adjust resistance':'غيّر المقاومة' }}</label><output id="amps" dir="ltr">8.7 mA</output></div>
<input type="range" id="res" min="0" max="4" value="1" step="1" dir="ltr">
<div class="row limits" dir="ltr"><span>220 Ω</span><span>990 Ω</span></div>
</div>
</section>
<section class="features">
<article><i>01</i><h2>{{ $en?'Choose parts':'اختر القطع' }}</h2><p>{{ $en?'Explore 24 components, from a single resistor to an Arduino Uno board.':'اختر من بين 24 نوعاً من القطع، من المقاومة البسيطة إلى لوحة Arduino Uno.' }}</p></article>
<article><i>02</i><h2>{{ $en?'Connect the pins':'صِل الأطراف' }}</h2><p>{{ $en?'Drag a wire from one pin to another. Zoom in or change the camera angle to check your work.':'اسحب السلك بين طرفين، وقرّب المشهد أو غيّر زاوية الرؤية لتفحص التوصيلات.' }}</p></article>
<article><i>03</i><h2>{{ $en?'Test and save':'اختبر واحفظ' }}</h2><p>{{ $en?'Run a simulation and inspect warnings. Sign in to save your circuit or export a JSON file.':'شغّل المحاكاة وراجع التنبيهات، ثم سجّل الدخول لحفظ دارتك أو تصدير نسخة JSON.' }}</p></article>
</section>
<script>
const slider=document.querySelector('#res')
slider.oninput=()=>{
 const i=+slider.value,r=[220,330,440,660,990][i]
 document.querySelector('#ohm').textContent=r+' Ω'
 slider.setAttribute('aria-valuetext',r+' Ω')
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
<h2>{{ $en?'1. Open an example':'١. افتح مثالاً جاهزاً' }}</h2><p>{{ $en?'Open Projects in the studio and choose the sensor indicator. Export your current work first if you need a copy.':'من المختبر، افتح «المشاريع» واختر مثال المؤشّر الذي يعمل بحسّاس. صدّر دارتك الحالية أولاً إذا بدك تحتفظ بنسخة منها.' }}</p>
<h2>{{ $en?'2. Connect the components':'٢. جرّب التوصيل' }}</h2><p>{{ $en?'Start a new circuit. Add a DC supply, a resistor and an LED. Connect V+ to resistor A, resistor B to LED A, and LED K to GND.':'للبدء من الصفر اختر دارة جديدة. أضف مصدر جهد ومقاومة وصمام LED. صِل V+ بالطرف A للمقاومة، والطرف B بالطرف A للصمام، ثم K بالطرف GND للمصدر.' }}</p>
<h2>{{ $en?'3. Check the reading':'٣. راقب النتيجة' }}</h2><p>{{ $en?'Set the supply to 5 V and the resistor to 330 Ω. Run the simulation and select the LED. Expect about 8.7 mA with the default settings. Raise the resistance and watch the current change.':'اضبط المصدر على 5 فولت والمقاومة على 330 أوم. شغّل المحاكاة وحدّد الصمام. مع القيم الافتراضية، ستقرأ قرابة 8.7 ميلي أمبير. جرّب رفع المقاومة وراقب تغيّر التيار.' }}</p>
<h2>{{ $en?'4. Save your work':'٤. احفظ عملك' }}</h2><p>{{ $en?'Sign in to save projects or download JSON. Guest changes are lost on refresh.':'سجّل الدخول للحفظ في حسابك أو لتنزيل نسخة JSON عبر «تصدير». إذا كنت زائراً، ستفقد التغييرات عند إعادة تحميل الصفحة.' }}</p>
@elseif($page==='about')
<p>{{ $en?'Collectify is a virtual electronics lab where you can try a circuit before assembling it. Work in 2D or explore parts and wiring in 3D.':'Collectify مختبر إلكترونيات تعليمي يتيح لك تجربة دارة قبل تركيبها. يمكنك العمل بمخطّط ثنائي الأبعاد أو مشاهدة القطع والأسلاك بمجسّمات ثلاثية الأبعاد.' }}</p>
<h2>{{ $en?'What can I simulate?':'ماذا تحاكي الدارة؟' }}</h2><p>{{ $en?'The lab estimates voltage and current and models digital signals and capacitor charging. Diagnostics highlight problems such as conflicting supplies and excessive LED current.':'يحسب المختبر الجهد والتيار بنموذج مبسّط، ويحاكي إشارات رقمية وشحن المكثّفات. توضّح لوحة التشخيص مشكلات مثل تعارض مصادر الجهد أو تجاوز تيار الصمام.' }}</p>
<h2>{{ $en?'Model limitations':'حدود المحاكاة' }}</h2><p>{{ $en?'The CPU, memory and Arduino models are educational. They do not execute Arduino sketches or predict heat and exact hardware behavior.':'نماذج المعالج والذاكرة والأردوينو تعليمية. لا تنفّذ برامج Arduino ولا تحسب الحرارة أو سلوك جميع القطع الفعلية بدقة.' }}</p>
@elseif($page==='privacy')
<h2>{{ $en?'On your device':'على جهازك' }}</h2><p>{{ $en?'We store language and appearance preferences locally. Guest projects are not saved automatically.':'يحتفظ المتصفح باللغة والمظهر المختارين في التخزين المحلي. لا تُحفظ دارات الزائر تلقائياً.' }}</p>
<h2>{{ $en?'Accounts and projects':'الحساب والمشاريع' }}</h2><p>{{ $en?'We store your name, email, password hash and last sign-in. Saved designs are stored on our server and accessible to the site administrator. Cookies maintain sessions and protect forms.':'عند التسجيل نخزّن الاسم والبريد وبصمة كلمة المرور ووقت آخر دخول. يمكن لمسؤول الموقع الاطلاع على التصاميم المحفوظة. عند الحفظ بحسابك تُخزّن أسماء المشاريع وتصاميمها على الخادم. نستخدم ملفات تعريف الارتباط لإدارة الجلسة وحماية النماذج.' }}</p>
<h2>{{ $en?'Messages':'رسائل التواصل' }}</h2><p>{{ $en?'We store your email, message and submission date to respond to requests. Never send passwords or keys. For data questions or deletion requests use our':'نحفظ عنوان البريد ونص الرسالة وتاريخها لمتابعة طلبك. لا ترسل كلمات مرور أو مفاتيح سرية. للاستفسار عن بياناتك أو طلب حذفها استخدم ' }}<a href="/contact">{{ $en?'contact form':'نموذج التواصل' }}</a>.</p>
<h2>{{ $en?'Analytics':'التحليلات' }}</h2>
<p>{{ $en?'With permission, we record pages viewed, referral domains and a random browser ID and enable Google Analytics. Change your choice in the footer.':'بموافقتك نسجّل الصفحات التي زرتها ونطاق الإحالة ومعرّفاً عشوائياً للمتصفح ونفعّل Google Analytics. يمكنك تغيير اختيارك من التذييل.' }}</p>
@elseif($page==='contact')
<a dir="ltr" href="mailto:info@collectify.sbs">info@collectify.sbs</a>
<p>{{ $en?'Have a suggestion or a problem? Include the steps and your browser, without sharing passwords.':'عندك اقتراح أو واجهتك مشكلة في المختبر؟ اكتب لنا الخطوات اللي جرّبتها واسم المتصفّح من دون إرسال كلمات مرور.' }}</p>
@if(session('sent'))<p class="success" role="status">{{ $en?'Message received. Thank you for reaching out.':'وصلتنا رسالتك، شكراً لتواصلك معنا.' }}</p>@endif
<form method="post" action="/contact">
@csrf
<label>{{ $en?'Email':'البريد الإلكتروني' }}<input name="email" type="email" autocomplete="email" dir="ltr" required maxlength="254" value="{{ old('email') }}"></label>
@error('email')<strong>{{ $message }}</strong>@enderror
<label>{{ $en?'Message':'الرسالة' }}<textarea name="message" dir="auto" required minlength="5" maxlength="3000" rows="6">{{ old('message') }}</textarea></label>
@error('message')<strong>{{ $message }}</strong>@enderror
<p>{{ $en?'We store your email and message to follow up.':'نحفظ بريدك ورسالتك لمتابعة طلبك. ' }}<a href="/privacy">{{ $en?'Privacy details':'تفاصيل الخصوصية' }}</a></p>
<button class="button">{{ $en?'Send message →':'إرسال الرسالة ←' }}</button>
</form>
@endif
@if($page!=='contact')<a class="button" href="{{config('app.studio_url',env('STUDIO_URL','https://collectify.sbs/'))}}">{{ $en?'Open studio →':'افتح المختبر ←' }}</a>@endif
</section>
@endif

@endsection
