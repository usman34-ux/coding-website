<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Admin Dashboard</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="rounded-lg bg-red-500 px-4 py-2 font-semibold hover:bg-red-400 transition">Logout</button>
            </form>
        </div>

        <div class="grid md:grid-cols-5 gap-4 mb-8">
            <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 p-5">
                <p class="text-gray-300">Total Users</p>
                <p class="text-3xl font-bold text-cyan-300 mt-1">{{ $totalUsers }}</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 p-5">
                <p class="text-gray-300">Total Admins</p>
                <p class="text-3xl font-bold text-cyan-300 mt-1">{{ $totalAdmins }}</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 p-5">
                <p class="text-gray-300">Contact Messages</p>
                <p class="text-3xl font-bold text-cyan-300 mt-1">{{ $totalMessages }}</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 p-5">
                <p class="text-gray-300">Projects</p>
                <p class="text-3xl font-bold text-cyan-300 mt-1">{{ $totalProjects }}</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 p-5">
                <p class="text-gray-300">Payments</p>
                <p class="text-3xl font-bold text-cyan-300 mt-1">{{ $totalPayments }}</p>
            </div>
        </div>

        <div class="flex gap-3 mb-6">
            <a href="{{ route('admin.messages') }}" class="rounded-lg bg-cyan-400 text-slate-900 px-4 py-2 font-semibold">Manage Messages</a>
            <a href="{{ route('admin.users') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Manage Users</a>
            <a href="{{ route('admin.projects.index') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Manage Projects</a>
            <a href="{{ route('admin.payments') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Manage Payments</a>
            <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-600 text-gray-200 px-4 py-2 font-semibold">User Dashboard</a>
        </div>

        <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 p-5">
            <h2 class="text-xl font-semibold mb-4">Recent Messages</h2>
            @if($recentMessages->isEmpty())
                <p class="text-gray-300">No messages yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($recentMessages as $message)
                        <div class="rounded-xl border border-slate-700 p-3">
                            <p class="font-semibold text-cyan-200">{{ $message->name }} <span class="text-gray-400 text-sm">({{ $message->email }})</span></p>
                            <p class="text-gray-300 mt-1">{{ $message->message }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>
