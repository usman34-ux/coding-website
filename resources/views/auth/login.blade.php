<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-cyan-500/20 bg-slate-900/80 backdrop-blur p-8">
        <h1 class="text-2xl font-bold mb-6">Login</h1>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-500/20 border border-emerald-400/40 px-4 py-2 text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-sm text-cyan-100">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                @error('email')
                    <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="text-sm text-cyan-100">Password</label>
                <input type="password" name="password" required class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                @error('password')
                    <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-300">
                <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-800">
                Remember me
            </label>
            <button type="submit" class="w-full rounded-lg bg-cyan-400 text-slate-900 py-2 font-bold hover:bg-cyan-300 transition">
                Login
            </button>
        </form>

        <p class="mt-4 text-sm text-gray-300">
            No account?
            <a href="{{ route('register') }}" class="text-cyan-300 hover:text-cyan-200">Create one</a>
        </p>
        <p class="mt-2 text-sm text-gray-300">
            <a href="{{ route('home') }}" class="text-cyan-300 hover:text-cyan-200">Back to website</a>
        </p>
    </div>
</body>
</html>
