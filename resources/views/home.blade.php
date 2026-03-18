@extends('layout')

@section('title','Home')

@section('content')
<section class="relative min-h-screen flex items-center overflow-hidden px-4 sm:px-6 md:px-12 pt-14">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_10%_20%,rgba(34,211,238,0.18),transparent_35%),radial-gradient(circle_at_90%_10%,rgba(59,130,246,0.15),transparent_30%),linear-gradient(160deg,rgba(2,6,23,.65),rgba(15,23,42,.8))]"></div>
    <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.06)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.06)_1px,transparent_1px)] bg-[size:48px_48px] opacity-30"></div>

    <div class="relative max-w-6xl mx-auto w-full grid lg:grid-cols-2 gap-10 items-center">
        <div class="fade-scroll text-center lg:text-left">
            <p class="inline-flex items-center gap-2 rounded-full bg-cyan-400/20 border border-cyan-300/40 px-4 py-1 text-sm text-cyan-100">
                <span class="w-2 h-2 rounded-full bg-cyan-300 animate-pulse"></span>
                Available For New Projects
            </p>
            <h1 class="mt-5 text-4xl sm:text-5xl md:text-6xl font-extrabold leading-tight">
                Build a <span class="text-cyan-300">Beautiful Website</span> That Converts Visitors Into Clients
            </h1>
            <p class="mt-5 text-lg text-slate-200 max-w-2xl mx-auto lg:mx-0">
                I design and develop premium web and mobile solutions for growing businesses with fast performance, modern UI, and reliable support.
            </p>
            <div class="mt-8 flex flex-wrap justify-center lg:justify-start gap-4">
                <a href="{{ route('contact') }}" class="group relative overflow-hidden rounded-full bg-cyan-400 px-8 py-4 font-bold text-slate-900 hover:bg-cyan-300 transition-all hover:-translate-y-1">
                    <span class="relative z-10">Start Project</span>
                </a>
                <a href="{{ route('portfolio') }}" class="rounded-full border border-white/30 bg-white/5 backdrop-blur px-8 py-4 font-semibold hover:bg-white hover:text-slate-900 transition-all">
                    View Portfolio
                </a>
            </div>
            <div class="mt-8 grid grid-cols-3 gap-3 max-w-md mx-auto lg:mx-0">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">
                    <p class="text-2xl font-bold text-cyan-200">100+</p>
                    <p class="text-xs text-slate-300">Clients</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">
                    <p class="text-2xl font-bold text-cyan-200">250+</p>
                    <p class="text-xs text-slate-300">Projects</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">
                    <p class="text-2xl font-bold text-cyan-200">5?</p>
                    <p class="text-xs text-slate-300">Ratings</p>
                </div>
            </div>
        </div>

        <div class="fade-scroll">
            <div class="relative mx-auto max-w-md rounded-[2rem] border border-cyan-300/30 bg-slate-900/70 backdrop-blur-xl p-6 shadow-[0_20px_60px_rgba(14,165,233,.28)]">
                <div class="absolute -top-8 -right-8 h-24 w-24 rounded-full bg-cyan-400/20 blur-2xl"></div>
                <div class="absolute -bottom-8 -left-8 h-24 w-24 rounded-full bg-blue-500/20 blur-2xl"></div>
                <img src="{{ asset('images/usman.jpg') }}" alt="Usman Tariq" class="relative mx-auto h-36 w-36 rounded-full object-cover border-4 border-cyan-300/80 shadow-[0_0_32px_rgba(34,211,238,.45)]">
                <h2 class="mt-5 text-center text-2xl font-bold">Usman Tariq</h2>
                <p class="text-center text-cyan-200">Full Stack Web & Mobile App Developer</p>
                <div class="mt-6 space-y-3 text-sm">
                    <p class="rounded-xl bg-white/5 border border-white/10 px-4 py-3">Laravel, React, Flutter and scalable API architecture.</p>
                    <p class="rounded-xl bg-white/5 border border-white/10 px-4 py-3">Modern UI/UX with SEO and performance optimization.</p>
                    <p class="rounded-xl bg-white/5 border border-white/10 px-4 py-3">Transparent process from planning to launch.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="relative px-4 sm:px-6 md:px-12 pb-12">
    <div class="max-w-6xl mx-auto fade-scroll">
        <p class="text-center text-xs uppercase tracking-[0.2em] text-slate-300 mb-5">Trusted By Growing Brands</p>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
            @foreach(['TechNova', 'BlueArc', 'Startly', 'NexaBuild', 'PrimeCart', 'SkillForge'] as $logo)
                <div class="rounded-xl border border-white/10 bg-white/5 py-4 text-center font-semibold text-slate-200 hover:bg-white/10 transition">{{ $logo }}</div>
            @endforeach
        </div>
    </div>
</section>

<div class="w-full overflow-hidden leading-none text-slate-900/60">
    <svg class="w-full h-12 md:h-16" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor" d="M0,64L48,74.7C96,85,192,107,288,106.7C384,107,480,85,576,64C672,43,768,21,864,26.7C960,32,1056,64,1152,80C1248,96,1344,96,1392,96L1440,96L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
    </svg>
</div>

<section class="relative py-20 px-4 sm:px-6 md:px-12 bg-slate-900/70">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 fade-scroll">
            <h2 class="text-4xl sm:text-5xl font-extrabold">My <span class="text-cyan-300">Services</span></h2>
            <p class="text-slate-300 mt-3 max-w-2xl mx-auto">Card-based modern service blocks with clear outcomes and polished interactions.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <article class="fade-scroll rounded-3xl border border-white/10 bg-white/5 p-7 hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 3.75h4.5m-7.5 3h10.5m-13.5 3h16.5m-14.25 3h12m-9.75 3h7.5"/></svg>
                </div>
                <h3 class="text-2xl font-bold">Web Development</h3>
                <p class="text-slate-300 mt-3">Business websites, admin panels and custom web apps built on Laravel + React stack.</p>
            </article>
            <article class="fade-scroll rounded-3xl border border-white/10 bg-white/5 p-7 hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17.25v1.5A2.25 2.25 0 0011.25 21h1.5A2.25 2.25 0 0015 18.75v-1.5m-6 0h6m-6 0a3 3 0 01-3-3V7.5a3 3 0 013-3h6a3 3 0 013 3v6.75a3 3 0 01-3 3"/></svg>
                </div>
                <h3 class="text-2xl font-bold">Mobile Apps</h3>
                <p class="text-slate-300 mt-3">Cross-platform Android and iOS apps in Flutter with clean UI and stable backend APIs.</p>
            </article>
            <article class="fade-scroll rounded-3xl border border-white/10 bg-white/5 p-7 hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.5 6.75h15m-15 5.25h15m-15 5.25h15"/></svg>
                </div>
                <h3 class="text-2xl font-bold">UI / UX Design</h3>
                <p class="text-slate-300 mt-3">Conversion-focused layouts, better hierarchy, and interaction design that feels premium.</p>
            </article>
        </div>
    </div>
</section>

<section class="relative py-20 px-4 sm:px-6 md:px-12 bg-[#081325]">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between gap-4 mb-10 fade-scroll">
            <div>
                <h2 class="text-4xl font-extrabold text-cyan-300">Featured Projects</h2>
                <p class="text-gray-300 mt-2">Latest work managed from admin CMS.</p>
            </div>
            <a href="{{ route('portfolio') }}" class="rounded-full border border-cyan-300 px-5 py-2 text-cyan-200 hover:bg-cyan-300 hover:text-slate-900 transition">
                View All
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredProjects as $project)
                <article id="{{ $project->slug }}" class="fade-scroll rounded-2xl border border-white/10 bg-white/5 overflow-hidden hover:-translate-y-2 transition-all duration-300">
                    @if($project->image_url)
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-44 object-cover">
                    @endif
                    <div class="p-5">
                        <h3 class="text-xl font-bold">{{ $project->title }}</h3>
                        <p class="text-gray-300 mt-2">{{ $project->excerpt ?: 'Professional project delivered for business growth.' }}</p>
                        @if($project->tech_stack)
                            <p class="text-sm text-cyan-200 mt-3">Stack: {{ $project->tech_stack }}</p>
                        @endif
                        <div class="flex gap-2 mt-4">
                            @if($project->project_url)
                                <a href="{{ $project->project_url }}" target="_blank" class="rounded-lg bg-cyan-400 px-3 py-2 text-sm font-semibold text-slate-900">Live Demo</a>
                            @endif
                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" class="rounded-lg border border-cyan-300 px-3 py-2 text-sm font-semibold text-cyan-200">GitHub</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-white/10 bg-white/5 p-8 text-center text-gray-300">
                    No featured projects yet. Add projects from admin panel to show here.
                </div>
            @endforelse
        </div>
    </div>
</section>

<div class="w-full overflow-hidden leading-none text-[#081325]">
    <svg class="w-full h-12 md:h-16" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor" d="M0,32L48,48C96,64,192,96,288,101.3C384,107,480,85,576,69.3C672,53,768,43,864,53.3C960,64,1056,96,1152,101.3C1248,107,1344,85,1392,74.7L1440,64L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
    </svg>
</div>

<section class="py-20 px-4 sm:px-6 md:px-12 bg-slate-900/80">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 fade-scroll">
            <h2 class="text-4xl sm:text-5xl font-extrabold">Results You Can <span class="text-cyan-300">Trust</span></h2>
            <p class="text-slate-300 mt-3">Testimonials, social proof and measurable outcomes.</p>
        </div>

        <div class="grid sm:grid-cols-3 gap-5 mb-10">
            <div class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6 text-center">
                <p class="text-4xl font-extrabold text-cyan-200 counter" data-target="250">0</p>
                <p class="mt-2 text-slate-300">Projects Delivered</p>
            </div>
            <div class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6 text-center">
                <p class="text-4xl font-extrabold text-cyan-200 counter" data-target="100">0</p>
                <p class="mt-2 text-slate-300">Happy Clients</p>
            </div>
            <div class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6 text-center">
                <p class="text-4xl font-extrabold text-cyan-200">24/7</p>
                <p class="mt-2 text-slate-300">Support Response</p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <p class="text-slate-200">"Website design and speed dono outstanding thay. Leads increase ho gayi within weeks."</p>
                <p class="mt-4 text-cyan-200 font-semibold">Adeel Khan, Startup Founder</p>
            </article>
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <p class="text-slate-200">"Professional communication, clean code and proper timelines. Highly recommended."</p>
                <p class="mt-4 text-cyan-200 font-semibold">Hira Malik, Ecommerce Owner</p>
            </article>
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <p class="text-slate-200">"Mobile app UI bohat smooth hai. Team ne har requirement practical way me solve ki."</p>
                <p class="mt-4 text-cyan-200 font-semibold">Usama Tariq, Product Manager</p>
            </article>
        </div>
    </div>
</section>

<section class="relative py-20 px-4 sm:px-6 md:px-12 overflow-hidden bg-[#081325]">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(34,211,238,.18),transparent_45%)]"></div>
    <div class="relative max-w-5xl mx-auto">
        <div class="text-center mb-12 fade-scroll">
            <h2 class="text-4xl sm:text-5xl font-extrabold text-cyan-300">Quick Project Estimator</h2>
            <p class="text-gray-300 mt-3">Choose your requirements and get an instant estimated budget and timeline.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="fade-scroll rounded-3xl bg-white/5 border border-cyan-400/20 backdrop-blur-lg p-6 space-y-5">
                <div>
                    <label class="block text-sm text-cyan-200 mb-2">Project Type</label>
                    <select id="estType" class="w-full rounded-xl bg-slate-900/70 border border-cyan-500/30 px-4 py-3 text-white">
                        <option value="120000">Business Website</option>
                        <option value="220000">Ecommerce Website</option>
                        <option value="300000">Mobile App</option>
                        <option value="450000">Web + Mobile App</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-cyan-200 mb-2">Design Level</label>
                    <select id="estDesign" class="w-full rounded-xl bg-slate-900/70 border border-cyan-500/30 px-4 py-3 text-white">
                        <option value="1">Standard</option>
                        <option value="1.25">Premium</option>
                        <option value="1.5">Enterprise</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-cyan-200 mb-2">Delivery Speed</label>
                    <select id="estSpeed" class="w-full rounded-xl bg-slate-900/70 border border-cyan-500/30 px-4 py-3 text-white">
                        <option value="1">Normal (Best Price)</option>
                        <option value="1.15">Priority</option>
                        <option value="1.3">Urgent</option>
                    </select>
                </div>
                <button id="estimateBtn" type="button" class="w-full rounded-xl bg-cyan-400 text-black font-bold py-3 hover:bg-cyan-300 transition">
                    Calculate Estimate
                </button>
            </div>

            <div class="fade-scroll rounded-3xl bg-gradient-to-br from-cyan-500/15 to-blue-500/15 border border-cyan-400/30 p-6">
                <p class="text-sm uppercase tracking-wider text-cyan-200">Estimated Budget</p>
                <p id="estimatePrice" class="text-4xl font-extrabold text-white mt-2">PKR 120,000</p>
                <p id="estimateTimeline" class="text-cyan-100 mt-3">Timeline: 3 to 4 weeks</p>
                <p class="text-gray-300 mt-6 text-sm">This is an approximate quote for quick planning. Final quote depends on scope and integrations.</p>
                <a href="{{ route('contact') }}" class="inline-flex mt-8 items-center rounded-full bg-white text-slate-900 px-6 py-3 font-semibold hover:bg-cyan-100 transition">
                    Discuss Final Quote
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const estType = document.getElementById('estType');
    const estDesign = document.getElementById('estDesign');
    const estSpeed = document.getElementById('estSpeed');
    const estimateBtn = document.getElementById('estimateBtn');
    const estimatePrice = document.getElementById('estimatePrice');
    const estimateTimeline = document.getElementById('estimateTimeline');

    const timelineByType = {
        '120000': '3 to 4 weeks',
        '220000': '5 to 7 weeks',
        '300000': '8 to 10 weeks',
        '450000': '10 to 14 weeks',
    };

    if (estType && estDesign && estSpeed && estimateBtn && estimatePrice && estimateTimeline) {
        estimateBtn.addEventListener('click', () => {
            const base = Number(estType.value);
            const designMultiplier = Number(estDesign.value);
            const speedMultiplier = Number(estSpeed.value);
            const finalPrice = Math.round(base * designMultiplier * speedMultiplier);

            estimatePrice.textContent = `PKR ${finalPrice.toLocaleString()}`;
            estimateTimeline.textContent = `Timeline: ${timelineByType[estType.value]}`;
        });
    }

    const counters = document.querySelectorAll('.counter');
    const runCounter = (el) => {
        const target = Number(el.dataset.target || 0);
        const duration = 1200;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const value = Math.round(target * progress);
            el.textContent = `${value}+`;
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    };

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                runCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach((counter) => counterObserver.observe(counter));
});
</script>
@endsection