<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsmanTech - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans min-h-screen text-white bg-[#020617] overflow-x-hidden">

<!-- ===== PROFESSIONAL GLOBAL BACKGROUND ===== -->
<div class="fixed inset-0 -z-10 overflow-hidden bg-[#020617]">
    <!-- Base Gradient -->
    <div class="absolute inset-0 bg-[radial-gradient(120%_120%_at_50%_10%,#020617_35%,#0e7490_100%)]"></div>

    <!-- Floating Glow Effects -->
    <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-cyan-500/20 rounded-full blur-[140px] animate-pulse"></div>
    <div class="absolute top-1/3 -right-40 w-[600px] h-[600px] bg-blue-600/20 rounded-full blur-[160px] animate-pulse"></div>
    <div class="absolute bottom-0 left-1/4 w-[400px] h-[400px] bg-teal-500/20 rounded-full blur-[130px] animate-pulse"></div>
</div>

<!-- ===== HEADER ===== -->
<header class="fixed top-0 left-0 w-full z-50 bg-black/20 backdrop-blur-lg border-b border-white/10">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
        <h1 class="text-xl font-bold tracking-tighter">
            Usman Tariq<span class="text-cyan-400">Tech</span>
        </h1>

        <nav class="space-x-6 text-sm md:text-base">
            <a href="{{ url('/') }}" class="hover:text-cyan-400 transition">Home</a>
            <a href="{{ url('/services') }}" class="hover:text-cyan-400 transition">Services</a>
            <a href="{{ url('/about') }}" class="hover:text-cyan-400 transition">About</a>
            <a href="{{ url('/contact') }}" class="hover:text-cyan-400 transition">Contact</a>
        </nav>
    </div>
</header>

<!-- ===== PAGE CONTENT ===== -->
<main class="pt-24">
    @yield('content')
</main>

<!-- ===== WHATSAPP FLOATING BUTTON ===== -->
<a href="https://wa.me/923020828034" target="_blank"
   class="fixed bottom-5 right-5 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-2xl transition-transform hover:scale-110 z-50">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
        <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.06 3.973L0 16l4.104-1.076a7.858 7.858 0 0 0 3.888 1.029h.001c4.367 0 7.926-3.559 7.93-7.93a7.854 7.854 0 0 0-2.322-5.669z"/>
    </svg>
</a>

<!-- ===== FOOTER ===== -->
<footer class="bg-black/40 backdrop-blur-md text-center py-6 text-sm text-gray-500 border-t border-white/5">
    © 2026 UsmanBusiness – Web & App Developer
</footer>

</body>
</html>