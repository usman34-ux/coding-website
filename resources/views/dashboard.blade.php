<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">User Dashboard</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="rounded-lg bg-red-500 px-4 py-2 font-semibold hover:bg-red-400 transition">Logout</button>
            </form>
        </div>

        <div class="rounded-2xl border border-cyan-500/20 bg-slate-900/70 p-6">
            <p class="text-lg">Welcome, <span class="font-bold text-cyan-300">{{ auth()->user()->name }}</span></p>
            <p class="text-gray-300 mt-2">Email: {{ auth()->user()->email }}</p>
            <p class="text-gray-300 mt-2">Account Type: {{ auth()->user()->is_admin ? 'Admin' : 'User' }}</p>

            <div class="mt-6 flex gap-3 flex-wrap">
                <a href="{{ route('home') }}" class="rounded-lg bg-cyan-400 text-slate-900 px-4 py-2 font-semibold">Go to Website</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Open Admin Panel</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
