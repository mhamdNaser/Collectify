(()=>{
 const root=document.documentElement
 root.dataset.theme=localStorage.getItem('collectify-theme')||'light'
 window.toggleTheme=()=>{
  root.dataset.theme=root.dataset.theme==='dark'?'light':'dark'
  localStorage.setItem('collectify-theme',root.dataset.theme)
 }
 const id='G-7Q81EG8TH7'
 const choice='collectify-analytics'
 let active=false
 async function measure(){
  if(active)return
  active=true
  if(['collectify.sbs','www.collectify.sbs'].includes(location.hostname)){
   window.dataLayer=window.dataLayer||[]
   window.gtag=function(){dataLayer.push(arguments)}
   gtag('js',new Date())
   gtag('config',id,{page_location:location.origin+location.pathname,allow_google_signals:false})
   const tag=document.createElement('script')
   tag.async=true
   tag.src='https://www.googletagmanager.com/gtag/js?id='+id
   document.head.append(tag)
  }
  try{
   const token=document.querySelector('meta[name=csrf-token]')?.content||(await (await fetch('/api/session')).json()).csrf
   const visitor=localStorage.getItem('collectify-browser')||crypto.randomUUID()
   localStorage.setItem('collectify-browser',visitor)
   const ref=document.referrer&&new URL(document.referrer).hostname
   await fetch('/api/visit',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token,Accept:'application/json'},body:JSON.stringify({visitor,page:document.body.dataset.page||'studio',source:ref===location.hostname?'internal':ref||'direct'})})
  }catch{}
 }
 window.analyticsSettings=()=>{
  if(document.querySelector('.consent'))return
  const en=root.lang==='en'
  const box=document.createElement('aside')
  box.className='consent'
  box.dir=en?'ltr':'rtl'
  box.style.cssText='position:fixed;bottom:16px;inset-inline-start:16px;z-index:5000;max-width:min(400px,90vw);padding:18px;background:#111827;color:white;border-radius:16px;box-shadow:0 6px 24px #0003;font:15px/1.7 system-ui'
  box.textContent=en?'Allow anonymous browser counts and Google Analytics to measure site usage?':'هل تسمح بإحصاء المتصفحات بمعرّف عشوائي وتفعيل Google Analytics لقياس استخدام الموقع؟'
  box.append(document.createElement('br'))
  for(const allow of [true,false]){
   const btn=document.createElement('button')
   btn.textContent=allow?(en?'Allow':'أوافق'):(en?'Decline':'أرفض')
   btn.style.cssText='cursor:pointer;margin:10px 0 0 8px;padding:7px 17px;background:#f7f5f0;border:0;border-radius:8px;color:#0a0f1c;font:inherit'
   btn.onclick=()=>{
    localStorage.setItem(choice,allow?'yes':'no')
    box.remove()
    window['ga-disable-'+id]=!allow
    if(allow)measure()
    else localStorage.removeItem('collectify-browser')
   }
   box.append(btn)
  }
  document.body.append(box)
 }
 document.addEventListener('DOMContentLoaded',()=>{
  if(document.body.dataset.page==='admin')return
  if(document.body.dataset.page)localStorage.setItem('studio-lang',root.lang)
  if(localStorage.getItem(choice)==='yes')measure()
  else if(!localStorage.getItem(choice)&&location.hostname.endsWith('collectify.sbs'))analyticsSettings()
 })
})()
