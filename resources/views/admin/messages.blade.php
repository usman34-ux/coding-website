<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Contact Messages</h1>
            <div class="flex gap-3">
                <a href="{{ route('admin.projects.index') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Projects</a>
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Back to Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="rounded-lg bg-red-500 px-4 py-2 font-semibold hover:bg-red-400 transition">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-500/20 border border-emerald-400/40 px-4 py-2 text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl overflow-hidden border border-slate-800">
            <table class="w-full">
                <thead class="bg-slate-900">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Message</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-slate-900/40">
                    @forelse($contacts as $contact)
                        <tr class="border-t border-slate-800">
                            <td class="px-4 py-3">{{ $contact->id }}</td>
                            <td class="px-4 py-3">{{ $contact->name }}</td>
                            <td class="px-4 py-3">{{ $contact->email }}</td>
                            <td class="px-4 py-3">{{ $contact->message }}</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('admin.message.delete', $contact->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg bg-red-500 px-3 py-1 text-sm font-semibold hover:bg-red-400 transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-300">No messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
