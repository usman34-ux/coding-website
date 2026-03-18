@extends('layout')

@section('title', 'Services')

@section('content')
<section class="relative py-24 px-4 sm:px-6 md:px-12 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_8%_20%,rgba(56,189,248,.18),transparent_30%),radial-gradient(circle_at_90%_10%,rgba(96,165,250,.12),transparent_35%)]"></div>
    <div class="relative max-w-6xl mx-auto text-center fade-scroll">
        <p class="inline-flex rounded-full bg-cyan-500/20 border border-cyan-300/40 px-4 py-1 text-xs uppercase tracking-[0.2em] text-cyan-100">Professional Services</p>
        <h1 class="mt-5 text-4xl sm:text-5xl md:text-6xl font-extrabold">Premium Digital Services For <span class="text-cyan-300">Business Growth</span></h1>
        <p class="mt-4 text-slate-300 max-w-3xl mx-auto text-lg">Web, mobile and product design services with measurable outcomes, clean execution and modern aesthetics.</p>
    </div>
</section>

<section class="py-8 px-4 sm:px-6 md:px-12">
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-6">
        <article class="fade-scroll rounded-3xl border border-white/10 bg-white/5 p-7 hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
            <div class="w-14 h-14 rounded-xl bg-cyan-500/20 flex items-center justify-center mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 5.25h16.5v13.5H3.75z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.25 8.25h7.5M8.25 12h3.75"/></svg>
            </div>
            <h2 class="text-2xl font-bold">Web Development</h2>
            <p class="text-slate-300 mt-3">Corporate websites, web apps, CMS and admin dashboards optimized for SEO and performance.</p>
            <ul class="mt-5 text-sm text-slate-300 space-y-2">
                <li>Laravel and React architecture</li>
                <li>SEO-ready structure and speed optimization</li>
                <li>Secure, scalable deployment setup</li>
            </ul>
        </article>

        <article class="fade-scroll rounded-3xl border border-white/10 bg-white/5 p-7 hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
            <div class="w-14 h-14 rounded-xl bg-cyan-500/20 flex items-center justify-center mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 4.5h6A2.25 2.25 0 0117.25 6.75v10.5A2.25 2.25 0 0115 19.5H9a2.25 2.25 0 01-2.25-2.25V6.75A2.25 2.25 0 019 4.5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 16.5h3"/></svg>
            </div>
            <h2 class="text-2xl font-bold">Mobile App Development</h2>
            <p class="text-slate-300 mt-3">Cross-platform Android and iOS apps with smooth UX, efficient backend integration and reliable releases.</p>
            <ul class="mt-5 text-sm text-slate-300 space-y-2">
                <li>Flutter-based app development</li>
                <li>Realtime APIs and push notification setup</li>
                <li>Play Store and App Store deployment support</li>
            </ul>
        </article>

        <article class="fade-scroll rounded-3xl border border-white/10 bg-white/5 p-7 hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
            <div class="w-14 h-14 rounded-xl bg-cyan-500/20 flex items-center justify-center mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-cyan-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.5 7.5h15m-15 4.5h15m-15 4.5h9"/></svg>
            </div>
            <h2 class="text-2xl font-bold">UI / UX Design</h2>
            <p class="text-slate-300 mt-3">Interfaces with clear hierarchy, modern typography, and conversion-focused user journeys.</p>
            <ul class="mt-5 text-sm text-slate-300 space-y-2">
                <li>Design systems and reusable components</li>
                <li>Landing page and funnel optimization</li>
                <li>Responsive design for all screen sizes</li>
            </ul>
        </article>
    </div>
</section>

<div class="w-full overflow-hidden leading-none text-slate-900/60">
    <svg class="w-full h-12 md:h-16" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor" d="M0,64L48,74.7C96,85,192,107,288,106.7C384,107,480,85,576,64C672,43,768,21,864,26.7C960,32,1056,64,1152,80C1248,96,1344,96,1392,96L1440,96L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
    </svg>
</div>

<section class="py-20 px-4 sm:px-6 md:px-12 bg-slate-900/70">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10 fade-scroll">
            <h2 class="text-4xl sm:text-5xl font-extrabold">How We Work</h2>
            <p class="text-slate-300 mt-3">A clear process that keeps timelines and quality under control.</p>
        </div>
        <div class="grid md:grid-cols-4 gap-5">
            @foreach([
                ['title' => 'Discovery', 'desc' => 'Goals, audience and feature scope finalized.'],
                ['title' => 'Planning', 'desc' => 'Architecture, timeline and milestones locked.'],
                ['title' => 'Build', 'desc' => 'Development with weekly progress updates.'],
                ['title' => 'Launch', 'desc' => 'Testing, deployment and post-launch support.'],
            ] as $step)
                <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-6 hover:border-cyan-300/50 transition">
                    <h3 class="text-xl font-bold text-cyan-200">{{ $step['title'] }}</h3>
                    <p class="text-slate-300 mt-2 text-sm">{{ $step['desc'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-12 text-center fade-scroll">
            <a href="{{ route('contact') }}" class="inline-flex rounded-full bg-cyan-400 px-8 py-4 font-bold text-slate-900 hover:bg-cyan-300 transition hover:-translate-y-1">Start Your Project</a>
        </div>
    </div>
</section>
@endsection
