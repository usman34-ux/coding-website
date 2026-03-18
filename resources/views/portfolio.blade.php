@extends('layout')

@section('title', 'Portfolio')
@section('meta_description', 'Explore recent projects built by UsmanTech including websites, web apps, and mobile apps.')
@section('meta_keywords', 'portfolio, web projects, mobile app projects, Laravel, Flutter')

@section('content')
<section class="relative py-24 px-4 sm:px-6 md:px-12 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_8%_18%,rgba(34,211,238,.18),transparent_32%),radial-gradient(circle_at_92%_12%,rgba(59,130,246,.14),transparent_36%)]"></div>
    <div class="relative max-w-6xl mx-auto text-center fade-scroll">
        <p class="inline-flex rounded-full bg-cyan-500/20 border border-cyan-300/40 px-4 py-1 text-xs uppercase tracking-[0.2em] text-cyan-100">Portfolio</p>
        <h1 class="mt-5 text-4xl sm:text-5xl md:text-6xl font-extrabold">Work That Drives <span class="text-cyan-300">Business Results</span></h1>
        <p class="text-gray-300 mt-4 max-w-3xl mx-auto text-lg">Selected projects across websites, web apps and mobile experiences delivered for real client growth.</p>
    </div>
</section>

<section class="px-4 sm:px-6 md:px-12 pb-8">
    <div class="max-w-6xl mx-auto grid sm:grid-cols-3 gap-4">
        <div class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <p class="text-3xl font-extrabold text-cyan-200">250+</p>
            <p class="text-sm text-slate-300 mt-1">Projects Delivered</p>
        </div>
        <div class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <p class="text-3xl font-extrabold text-cyan-200">100+</p>
            <p class="text-sm text-slate-300 mt-1">Clients Served</p>
        </div>
        <div class="fade-scroll rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <p class="text-3xl font-extrabold text-cyan-200">5?</p>
            <p class="text-sm text-slate-300 mt-1">Satisfaction</p>
        </div>
    </div>
</section>

<section class="relative px-4 sm:px-6 md:px-12 pb-20">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($projects as $project)
                <article class="fade-scroll rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm overflow-hidden hover:-translate-y-2 hover:border-cyan-300/50 transition-all duration-300">
                    @if($project->image_url)
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-xl font-bold">{{ $project->title }}</h2>
                            @if($project->is_featured)
                                <span class="text-xs px-2 py-1 rounded-full bg-cyan-400/20 border border-cyan-400/40 text-cyan-200">Featured</span>
                            @endif
                        </div>
                        @if($project->excerpt)
                            <p class="text-gray-300 mt-3">{{ $project->excerpt }}</p>
                        @endif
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
                    Projects will be published here soon.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-12 fade-scroll">
            <a href="{{ route('contact') }}" class="inline-flex rounded-full bg-cyan-400 px-8 py-4 font-bold text-slate-900 hover:bg-cyan-300 transition">Discuss Your Project</a>
        </div>
    </div>
</section>
@endsection
