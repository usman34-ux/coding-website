@extends('layout')

@section('title', 'About Us')

@section('content')
<section class="relative py-24 px-4 sm:px-6 md:px-12 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_15%_20%,rgba(34,211,238,.18),transparent_32%),radial-gradient(circle_at_90%_12%,rgba(59,130,246,.14),transparent_35%)]"></div>
    <div class="relative max-w-6xl mx-auto grid lg:grid-cols-2 gap-10 items-center">
        <div class="fade-scroll">
            <p class="inline-flex rounded-full bg-cyan-500/20 border border-cyan-300/40 px-4 py-1 text-xs uppercase tracking-[0.2em] text-cyan-100">About UsmanTech</p>
            <h1 class="mt-5 text-4xl sm:text-5xl md:text-6xl font-extrabold">Building Reliable Digital Products With <span class="text-cyan-300">Design + Engineering</span></h1>
            <p class="mt-5 text-lg text-slate-200">I am Usman Tariq, a full stack web and mobile developer focused on premium UI, scalable backend architecture and business-first execution.</p>
            <p class="mt-3 text-slate-300">My goal is simple: deliver products that look modern, load fast and produce real business results.</p>
            <div class="mt-7 grid grid-cols-3 gap-3 max-w-md">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">
                    <p class="text-2xl font-bold text-cyan-200">5+</p>
                    <p class="text-xs text-slate-300">Years Learning</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">
                    <p class="text-2xl font-bold text-cyan-200">250+</p>
                    <p class="text-xs text-slate-300">Projects</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">
                    <p class="text-2xl font-bold text-cyan-200">100+</p>
                    <p class="text-xs text-slate-300">Clients</p>
                </div>
            </div>
        </div>

        <div class="fade-scroll">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-7">
                <h2 class="text-2xl font-bold">Core Expertise</h2>
                <div class="mt-5 space-y-4">
                    @foreach([
                        ['label' => 'Laravel and API Engineering', 'value' => 95],
                        ['label' => 'Frontend UI (React / Blade)', 'value' => 90],
                        ['label' => 'Flutter App Development', 'value' => 88],
                        ['label' => 'UI / UX and Product Thinking', 'value' => 92],
                    ] as $skill)
                        <div>
                            <div class="flex items-center justify-between text-sm mb-2">
                                <span class="text-slate-200">{{ $skill['label'] }}</span>
                                <span class="text-cyan-200">{{ $skill['value'] }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-cyan-300 to-blue-400" style="width: {{ $skill['value'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<div class="w-full overflow-hidden leading-none text-slate-900/60">
    <svg class="w-full h-12 md:h-16" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor" d="M0,32L48,48C96,64,192,96,288,101.3C384,107,480,85,576,69.3C672,53,768,43,864,53.3C960,64,1056,96,1152,101.3C1248,107,1344,85,1392,74.7L1440,64L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
    </svg>
</div>

<section class="py-20 px-4 sm:px-6 md:px-12 bg-slate-900/75">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 fade-scroll">
            <h2 class="text-4xl sm:text-5xl font-extrabold">Education and Growth Timeline</h2>
            <p class="text-slate-300 mt-3">A practical journey from cybersecurity academics to full product delivery.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <p class="text-cyan-200 text-sm">2021 - 2025</p>
                <h3 class="text-xl font-bold mt-2">BS Cyber Security</h3>
                <p class="text-slate-300 mt-2">Islamia University Bahawalpur with focus on systems, security and software fundamentals.</p>
            </article>
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <p class="text-cyan-200 text-sm">Professional Track</p>
                <h3 class="text-xl font-bold mt-2">Web Engineering</h3>
                <p class="text-slate-300 mt-2">Laravel, MySQL, APIs and production-ready architecture through real client projects.</p>
            </article>
            <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6">
                <p class="text-cyan-200 text-sm">Current Focus</p>
                <h3 class="text-xl font-bold mt-2">Mobile + Product Delivery</h3>
                <p class="text-slate-300 mt-2">Flutter, Firebase and complete product lifecycle with UI/UX and deployment support.</p>
            </article>
        </div>

        <div class="text-center mt-12 fade-scroll">
            <a href="{{ route('contact') }}" class="inline-flex rounded-full border border-cyan-300 px-8 py-4 text-cyan-100 font-semibold hover:bg-cyan-300 hover:text-slate-900 transition">Work With Me</a>
        </div>
    </div>
</section>
@endsection
