@extends('layout')

@section('title','Home')

@section('content')

<!-- ===== HERO SECTION ===== -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">

    <!-- Grid Overlay -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.05)_1px,transparent_1px)] bg-[size:40px_40px] opacity-20"></div>

    <!-- Glow Behind Content -->
    <div class="absolute w-[600px] h-[600px] bg-cyan-500/20 rounded-full blur-[160px]"></div>

    <div class="relative max-w-3xl text-center px-6 mt-10">
        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 tracking-tight">
            Hi, I'm 
            <span class="text-cyan-400 drop-shadow-[0_0_25px_rgba(34,211,238,0.6)]">
                Usman Tariq
            </span>
        </h1>

        <p class="text-lg md:text-2xl mb-8 text-gray-300 leading-relaxed">
            Professional <b class="text-white">Full Stack Web & Mobile App Developer</b><br>
            I build modern websites, APIs & mobile applications.
        </p>

        <div class="flex justify-center gap-4 flex-wrap">
            <a href="/contact"
               class="bg-cyan-500 hover:bg-cyan-600 text-black px-8 py-4 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1">
                Hire Me
            </a>

            <a href="https://wa.me/923020828034" target="_blank"
               class="border border-white/20 bg-white/5 backdrop-blur-sm text-white px-8 py-4 rounded-full hover:bg-white hover:text-black transition-all shadow-lg">
                WhatsApp Me
            </a>
        </div>
    </div>
</section>

<!-- ===== SERVICES SECTION ===== -->
<section class="relative py-24 px-6 overflow-hidden">

    <!-- Background Glow -->
    <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-cyan-500/10 rounded-full blur-[180px]"></div>

    <div class="relative max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold mb-16 text-center">My Services</h2>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- Service 1 -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all group backdrop-blur-sm">
                <div class="w-12 h-12 bg-cyan-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyan-500/40 transition">
                    <span class="text-cyan-400 font-bold">01</span>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-cyan-400">Web Development</h3>
                <p class="text-gray-400 leading-relaxed">
                    Laravel, React, APIs, Admin Panels, Business Websites.
                </p>
            </div>

            <!-- Service 2 -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all group backdrop-blur-sm">
                <div class="w-12 h-12 bg-cyan-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyan-500/40 transition">
                    <span class="text-cyan-400 font-bold">02</span>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-cyan-400">Mobile Apps</h3>
                <p class="text-gray-400 leading-relaxed">
                    Android & iOS apps using Flutter & modern backend.
                </p>
            </div>

            <!-- Service 3 -->
            <div class="bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all group backdrop-blur-sm">
                <div class="w-12 h-12 bg-cyan-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyan-500/40 transition">
                    <span class="text-cyan-400 font-bold">03</span>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-cyan-400">UI / UX Design</h3>
                <p class="text-gray-400 leading-relaxed">
                    Clean, modern and professional interfaces for users.
                </p>
            </div>

        </div>
    </div>
</section>

@endsection