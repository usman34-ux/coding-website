<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Projects - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Manage Projects</h1>
            <div class="flex gap-3">
                <a href="{{ route('admin.projects.create') }}" class="rounded-lg bg-cyan-400 text-slate-900 px-4 py-2 font-semibold">Add Project</a>
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-cyan-300 text-cyan-200 px-4 py-2 font-semibold">Dashboard</a>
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
                        <th class="px-4 py-3 text-left">Title</th>
                        <th class="px-4 py-3 text-left">Featured</th>
                        <th class="px-4 py-3 text-left">Published</th>
                        <th class="px-4 py-3 text-left">Sort</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-slate-900/40">
                    @forelse($projects as $project)
                        <tr class="border-t border-slate-800">
                            <td class="px-4 py-3">{{ $project->title }}</td>
                            <td class="px-4 py-3">{{ $project->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3">{{ $project->published_at ? $project->published_at->format('Y-m-d') : 'Draft' }}</td>
                            <td class="px-4 py-3">{{ $project->sort_order }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="rounded bg-blue-500 px-3 py-1 text-sm font-semibold text-white">Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded bg-red-500 px-3 py-1 text-sm font-semibold text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-300">No projects yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
