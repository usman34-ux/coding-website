<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Home') - UsmanTech</title>
<meta name="description" content="@yield('meta_description', 'UsmanTech builds modern websites, web apps, and mobile apps with Laravel, React, and Flutter.')">
<meta name="keywords" content="@yield('meta_keywords', 'UsmanTech, web developer, mobile app developer, Laravel developer, Pakistan')">
<meta name="robots" content="index,follow">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="UsmanTech">
<meta property="og:title" content="@yield('og_title', (trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')).' - UsmanTech' : 'UsmanTech'))">
<meta property="og:description" content="@yield('og_description', 'Professional web and mobile app solutions for businesses.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('images/usman.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('og_title', (trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')).' - UsmanTech' : 'UsmanTech'))">
<meta name="twitter:description" content="@yield('og_description', 'Professional web and mobile app solutions for businesses.')">
<meta name="twitter:image" content="{{ asset('images/usman.jpg') }}">
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ProfessionalService",
  "name": "UsmanTech",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('images/usman.jpg') }}",
  "description": "Web development and mobile app development services.",
  "areaServed": "Worldwide",
  "email": "usmanch0787@gmail.com"
}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="{{ asset('theme.css') }}">

<script>
tailwind.config = {
theme: {
extend: {
keyframes: {
marquee: {
'0%': { transform: 'translateX(100%)' },
'100%': { transform: 'translateX(-100%)' },
},
},
animation: {
marquee: 'marquee 20s linear infinite',
},
},
},
}
</script>

<style>
/* Gradient Background */
@keyframes gradientShift {
0% { background-position: 0% 0%; }
50% { background-position: 100% 100%; }
100% { background-position: 0% 0%; }
}

body {
font-family: 'Space Grotesk', sans-serif;
background: linear-gradient(45deg, #020617, #0a1a2f, #0c2746, #020617);
background-size: 400% 400%;
animation: gradientShift 30s ease infinite;
}
h1,h2,h3,h4,h5,h6{
font-family:'Sora', sans-serif;
letter-spacing:-0.01em;
}
main{
animation:pageEnter .45s ease both;
}
@keyframes pageEnter{
from{opacity:0; transform:translateY(14px);}
to{opacity:1; transform:translateY(0);}
}
#pageTransitionOverlay{
position:fixed;
inset:0;
background:radial-gradient(circle at 15% 20%, rgba(56,189,248,.16), transparent 45%), rgba(2,6,23,.72);
opacity:0;
pointer-events:none;
transition:opacity .28s ease;
z-index:1200;
}
body.page-transitioning #pageTransitionOverlay{
opacity:1;
}
body.page-transitioning main{
opacity:.35;
transform:translateY(8px);
transition:opacity .28s ease, transform .28s ease;
}
@media (prefers-reduced-motion: reduce){
  main{animation:none;}
  #pageTransitionOverlay{transition:none;}
  body.page-transitioning main{transition:none;}
}

/* Fade scroll animations */
.fade-scroll{
opacity:0;
transform:translateY(30px);
transition:1s;
}
.fade-scroll.show{
opacity:1;
transform:none;
}

/* Badge floating */
.badge{
position:fixed;
padding:.5rem 1rem;
border-radius:9999px;
background:linear-gradient(90deg,#0ff,#0af);
color:white;
font-weight:bold;
box-shadow:0 0 15px rgba(0,255,255,.5);
animation:floatBadge 4s ease-in-out infinite alternate;
z-index:60;
}
@keyframes floatBadge{
0%{transform:translateY(0)}
100%{transform:translateY(-15px)}
}

/* Particles */
.particle{
position:absolute;
width:10px;
height:10px;
background:rgba(0,255,255,.3);
border-radius:50%;
animation:floatParticle linear infinite;
}
@keyframes floatParticle{
0%{transform:translateY(0);opacity:.6}
100%{transform:translateY(-200px);opacity:0}
}

/* Typewriter */
.typewriter{
overflow:hidden;
border-right: .15em solid #0ff;
white-space: nowrap;
letter-spacing: .05em;
animation: blinkCursor 1s infinite;
}
@keyframes blinkCursor {
0%, 100% { border-color: transparent; }
50% { border-color: #0ff; }
}

/* Hamburger menu animation */
#mobileNavBtn span {
  display: block;
  height: 2px;
  width: 24px;
  background: white;
  margin: 4px 0;
  transition: 0.3s;
}
#mobileNavBtn.open span:nth-child(1){
  transform: rotate(45deg) translateY(8px);
}
#mobileNavBtn.open span:nth-child(2){
  opacity: 0;
}
#mobileNavBtn.open span:nth-child(3){
  transform: rotate(-45deg) translateY(-8px);
}

/* Mobile menu background updated */
#mobileNav{
  background: rgba(0,0,0,0.85);
  backdrop-blur: blur(10px);
}
.nav-link{
  position:relative;
  padding-bottom:.2rem;
}
.nav-link::after{
  content:"";
  position:absolute;
  left:0;
  bottom:-2px;
  width:100%;
  height:2px;
  border-radius:9999px;
  background:linear-gradient(90deg,#67e8f9,#93c5fd);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .25s ease;
}
.nav-link:hover::after,
.nav-link.nav-link-active::after{
  transform:scaleX(1);
}

/* Bonus Ultra Pro / Code Cards */
.bonus-card {
  position: relative;
  width: 100%;
  height: 100%;
  border-radius: 1rem;
  overflow: hidden;
  cursor: pointer;
  border: 2px solid #0ff;
  background: #0a1a2f;
  padding: 15px;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
}

.bonus-card h3 {
  color: #0ff;
  font-size: 1.4rem;
  font-weight: bold;
  z-index: 10;
  margin-bottom: 10px;
}

.live-code {
  flex: 1;
  font-family: monospace;
  color: #0ff;
  font-size: 0.9rem;
  overflow: hidden;
  position: relative;
}

.code-line {
  opacity: 0;
  transform: translateY(20px);
  animation: codeScroll 6s linear infinite;
}

.code-line:nth-child(1){ animation-delay: 0s; }
.code-line:nth-child(2){ animation-delay: 1s; }
.code-line:nth-child(3){ animation-delay: 2s; }
.code-line:nth-child(4){ animation-delay: 3s; }
.code-line:nth-child(5){ animation-delay: 4s; }
.code-line:nth-child(6){ animation-delay: 5s; }
.code-line:nth-child(7){ animation-delay: 6s; }

@keyframes codeScroll {
  0% { opacity: 0; transform: translateY(20px); }
  10% { opacity: 1; transform: translateY(0); }
  80% { opacity: 1; transform: translateY(0); }
  100% { opacity: 0; transform: translateY(-20px); }
}

.bonus-card:hover .code-line {
  animation-duration: 3s;
}

#scrollTopBtn{
position:fixed;
right:20px;
bottom:90px;
width:46px;
height:46px;
border-radius:9999px;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,#06b6d4,#0891b2);
color:white;
box-shadow:0 12px 24px rgba(8,145,178,.35);
opacity:0;
visibility:hidden;
transform:translateY(10px);
transition:all .25s ease;
z-index:55;
}
#scrollTopBtn.show{
opacity:1;
visibility:visible;
transform:translateY(0);
}
#mobileStickyCta{
position:fixed;
left:50%;
bottom:16px;
transform:translateX(-50%);
display:none;
align-items:center;
gap:.5rem;
padding:.75rem 1rem;
border-radius:9999px;
background:rgba(15,23,42,.9);
border:1px solid rgba(147,197,253,.45);
backdrop-filter:blur(10px);
box-shadow:0 8px 24px rgba(2,6,23,.4);
z-index:60;
}
@media (max-width: 768px){
  #mobileStickyCta{display:flex;}
  #scrollTopBtn{bottom:84px;}
}
</style>
</head>

<body class="text-white overflow-x-hidden">
<div id="pageTransitionOverlay" aria-hidden="true"></div>

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10">
<div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-cyan-500/20 rounded-full blur-[140px]"></div>
<div class="absolute top-1/3 -right-40 w-[600px] h-[600px] bg-blue-600/20 rounded-full blur-[160px]"></div>
<div class="absolute bottom-0 left-1/4 w-[400px] h-[400px] bg-teal-500/20 rounded-full blur-[130px]"></div>
</div>

<div id="heroParticles" class="absolute inset-0 -z-20"></div>

<!-- ===== HEADER / NAVBAR ===== -->
<header id="navbar" class="fixed top-0 w-full z-[999] bg-black/30 backdrop-blur-lg border-b border-white/10 transition-all duration-300">
  <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
    <h1 class="font-bold text-xl">Usman<span class="text-cyan-400">Tech</span></h1>

    <!-- Desktop nav -->
    <nav class="hidden md:flex space-x-6">
      <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Home</a>
      <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Services</a>
      <a href="{{ route('payment.create') }}" class="nav-link {{ request()->routeIs('payment.create') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Payment</a>
      <a href="{{ route('portfolio') }}" class="nav-link {{ request()->routeIs('portfolio') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Portfolio</a>
      <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">About</a>
      <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Contact</a>
      @auth
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Dashboard</a>
        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active text-amber-300' : 'text-amber-300' }} hover:text-amber-200 transition">Admin</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="hover:text-cyan-400 transition">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Login</a>
        <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'nav-link-active text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Sign Up</a>
      @endauth
    </nav>

    <!-- Mobile hamburger -->
    <div class="md:hidden">
      <button id="mobileNavBtn" class="flex flex-col justify-center items-center w-8 h-8 focus:outline-none">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>

  <!-- Mobile menu -->
  <div id="mobileNav" class="md:hidden fixed top-0 left-[-100%] w-3/4 h-screen flex flex-col justify-center items-start p-8 space-y-6 text-2xl text-white transition-all duration-300 z-50">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Home</a>
    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Services</a>
    <a href="{{ route('payment.create') }}" class="{{ request()->routeIs('payment.create') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Payment</a>
    <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Portfolio</a>
    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">About</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Contact</a>
    @auth
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Dashboard</a>
      @if(auth()->user()->is_admin)
        <a href="{{ route('admin.dashboard') }}" class="text-amber-300 hover:text-amber-200 transition">Admin</a>
      @endif
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="hover:text-cyan-400 transition">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Login</a>
      <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'text-cyan-300 font-semibold' : 'text-white' }} hover:text-cyan-400 transition">Sign Up</a>
    @endauth
  </div>
</header>

@if(request()->routeIs('home'))
<!-- WELCOME SCREEN -->
<div id="welcomeScreen"
 class="fixed inset-0 bg-black/90 flex items-center justify-center z-50 opacity-0 transition pointer-events-none">

<h1 id="welcomeText" class="text-5xl md:text-6xl font-bold text-cyan-400 typewriter text-center"></h1>
</div>

<!-- MARQUEE -->
<div class="relative w-full overflow-hidden border-b border-white/10 bg-black/20 backdrop-blur-sm py-2 mt-24">
<p class="animate-marquee whitespace-nowrap text-cyan-400 font-medium text-sm md:text-base">Welcome to UsmanTech. Explore latest services, offers, and business updates.</p>
</div>
@endif

<main class="pt-10">
@yield('content')
</main>

<!-- WHY CHOOSE US SECTION (END ME) -->
<section class="max-w-7xl mx-auto px-6 py-28">
  <div class="text-center mb-16 fade-scroll">
    <h2 class="text-5xl font-bold">
      Why <span class="text-cyan-400">Choose Us</span>
    </h2>
    <p class="mt-4 text-gray-400 max-w-xl mx-auto">
      Premium quality, modern design & reliable performance.
    </p>
  </div>

  <div class="grid md:grid-cols-3 gap-10">
    <!-- Card 1 -->
    <div class="fade-scroll relative rounded-2xl overflow-hidden border border-white/10 h-64 hover:-translate-y-3 transition">
      <div class="bonus-card">
        <h3>Fast Performance</h3>
        <div class="live-code">
          <pre class="code-line">// Load optimization...</pre>
          <pre class="code-line">let speed = "blazing fast";</pre>
          <pre class="code-line">console.log("Performance is fast!");</pre>
          <pre class="code-line">function render(){}</pre>
        </div>
        <p class="text-gray-300 mt-2">Optimized code & blazing fast loading speed.</p>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="fade-scroll relative rounded-2xl overflow-hidden border border-white/10 h-64 hover:-translate-y-3 transition">
      <div class="bonus-card">
        <h3>Premium UI/UX</h3>
        <div class="live-code">
          <pre class="code-line">// Animating UI elements...</pre>
          <pre class="code-line">const theme = "modern & sleek";</pre>
          <pre class="code-line">document.body.style.color = "#0ff";</pre>
          <pre class="code-line">function animate(){}</pre>
        </div>
        <p class="text-gray-300 mt-2">Clean, modern & animated user experiences.</p>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="fade-scroll relative rounded-2xl overflow-hidden border border-white/10 h-64 hover:-translate-y-3 transition">
      <div class="bonus-card">
        <h3>Premium Features</h3>
        <div class="live-code">
          <pre class="code-line">const greet = "Hello World!";</pre>
          <pre class="code-line">for(let i=0;i<5;i++){</pre>
          <pre class="code-line">  console.log("UsmanTech Ultra Pro");</pre>
          <pre class="code-line">}</pre>
          <pre class="code-line">function bonus(){ return "Ultra Pro Features"; }</pre>
        </div>
        <p class="text-gray-300 mt-2">Premium features for advanced users & developers.</p>
      </div>
    </div>
  </div>
</section>

<!-- BADGES -->
<div class="badge top-20 left-15">Top Rated</div>
<div class="badge bottom-32 right-10">100+ Clients</div>

<a id="mobileStickyCta" href="{{ route('contact') }}" class="md:hidden">
  <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
  <span class="text-sm font-semibold text-white">Start Project</span>
</a>

<!-- WHATSAPP BUTTON -->
<a href="https://wa.me/923020828034?text=Hello%20UsmanTech%21%20I%20am%20interested%20in%20your%20services."
   target="_blank"
   class="fixed bottom-5 right-5 w-14 h-14 bg-[#25D366] hover:bg-[#20b858]
          rounded-full shadow-2xl flex items-center justify-center
          transition-transform hover:scale-110 z-50">

  <svg xmlns="http://www.w3.org/2000/svg"
       viewBox="0 0 32 32"
       width="28"
       height="28"
       fill="white">
    <path d="M16.003 2.003C8.832 2.003 3.003 7.832 3.003 15.003c0 2.64.772 5.094 2.102 7.158L3 30l7.99-2.08a12.94 12.94 0 0 0 5.013 1.002c7.171 0 13-5.829 13-13s-5.829-13-13-13zm0 23.75c-1.69 0-3.344-.45-4.79-1.3l-.34-.2-4.74 1.24 1.27-4.61-.22-.35a9.97 9.97 0 0 1-1.55-5.33c0-5.52 4.49-10.01 10.01-10.01s10.01 4.49 10.01 10.01-4.49 10.01-10.01 10.01zm5.62-7.52c-.31-.16-1.85-.91-2.13-1.01-.29-.1-.5-.16-.71.16-.21.31-.82 1.01-1.01 1.22-.18.21-.37.24-.68.08-.31-.16-1.32-.49-2.52-1.56-.93-.83-1.56-1.85-1.74-2.16-.18-.31-.02-.48.14-.64.14-.14.31-.37.47-.56.16-.18.21-.31.31-.52.1-.21.05-.39-.02-.56-.08-.16-.71-1.72-.98-2.35-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.39-.29.31-1.12 1.09-1.12 2.65 0 1.56 1.15 3.07 1.31 3.28.16.21 2.27 3.47 5.5 4.87.77.33 1.37.53 1.84.68.77.24 1.47.21 2.02.13.62-.09 1.85-.76 2.11-1.5.26-.74.26-1.37.18-1.5-.08-.13-.29-.21-.6-.37z"/>
  </svg>
</a>

<button id="scrollTopBtn" type="button" aria-label="Back to top">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
    <path d="M12 5l-7 7 1.4 1.4L11 8.8V20h2V8.8l4.6 4.6L19 12z"/>
  </svg>
</button>

<footer class="bg-black/45 border-t border-white/10 mt-12">
  <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-4 gap-8">
    <div class="md:col-span-2">
      <h3 class="text-2xl font-bold text-white">Usman<span class="text-cyan-300">Tech</span></h3>
      <p class="text-gray-300 mt-3 max-w-md">Professional web and mobile app solutions focused on design quality, speed and business growth.</p>
    </div>
    <div>
      <h4 class="font-semibold text-white mb-3">Quick Links</h4>
      <ul class="space-y-2 text-sm text-gray-300">
        <li><a href="{{ route('home') }}" class="hover:text-cyan-300 transition">Home</a></li>
        <li><a href="{{ route('services') }}" class="hover:text-cyan-300 transition">Services</a></li>
        <li><a href="{{ route('portfolio') }}" class="hover:text-cyan-300 transition">Portfolio</a></li>
        <li><a href="{{ route('contact') }}" class="hover:text-cyan-300 transition">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-semibold text-white mb-3">Contact</h4>
      <p class="text-sm text-gray-300">WhatsApp: +92 302 0828034</p>
      <p class="text-sm text-gray-300 mt-1">Email: usmanch0787@gmail.com</p>
      <a href="{{ route('contact') }}" class="inline-flex mt-4 rounded-full bg-cyan-400 text-slate-900 px-4 py-2 text-sm font-semibold hover:bg-cyan-300 transition">Get Free Consultation</a>
    </div>
  </div>
  <div class="border-t border-white/10 py-4 text-center text-sm text-gray-400">
    &copy; 2026 UsmanTech. All rights reserved.
  </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded",()=>{

const btn=document.getElementById("mobileNavBtn");
const menu=document.getElementById("mobileNav");
const navbar=document.getElementById("navbar");
const scrollTopBtn=document.getElementById("scrollTopBtn");

let menuOpen=false;
let lastScroll=0;

btn.onclick=()=>{
menuOpen=!menuOpen;
menu.style.left=menuOpen?"0":"-100%";
btn.classList.toggle("open");
};

window.addEventListener("scroll",()=>{
if(menuOpen) return; 
let cur=window.scrollY;
navbar.style.transform=
(cur>lastScroll && cur>50)?"translateY(-100%)":"translateY(0)";
lastScroll=cur;
if(cur>350){
scrollTopBtn.classList.add("show");
}else{
scrollTopBtn.classList.remove("show");
}
});

document.querySelectorAll('#mobileNav a').forEach(link=>{
link.addEventListener('click',()=>{
menuOpen=false;
menu.style.left="-100%";
btn.classList.remove("open");
});
});

scrollTopBtn.addEventListener("click",()=>{
window.scrollTo({top:0,behavior:"smooth"});
});

// Hero particles
const hero = document.getElementById('heroParticles');
for(let j=0;j<30;j++){
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.left = Math.random() * innerWidth + 'px';
    p.style.top = Math.random() * innerHeight + 'px';
    p.style.animationDuration = (Math.random() * 5 + 5) + 's';
    hero.appendChild(p);
}

// Fade scroll observer
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('show'); });
});
document.querySelectorAll('.fade-scroll').forEach(el => observer.observe(el));

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if(!prefersReducedMotion){
  window.addEventListener('pageshow',()=>document.body.classList.remove('page-transitioning'));
  document.querySelectorAll('a[href]').forEach((link)=>{
    link.addEventListener('click',(event)=>{
      if(event.defaultPrevented) return;
      if(event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      if(link.target && link.target !== '_self') return;
      if(link.hasAttribute('download')) return;

      let url;
      try {
        url = new URL(link.href, window.location.href);
      } catch (_) {
        return;
      }

      const sameOrigin = url.origin === window.location.origin;
      const sameDocument = url.pathname === window.location.pathname && url.search === window.location.search;
      if(!sameOrigin || (sameDocument && url.hash)) return;

      event.preventDefault();
      document.body.classList.add('page-transitioning');
      setTimeout(()=>{ window.location.href = url.href; }, 260);
    });
  });
}

});
</script>

</body>
