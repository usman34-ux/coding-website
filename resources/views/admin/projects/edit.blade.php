<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project - UsmanTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('theme.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Edit Project</h1>
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="space-y-4 rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
            @csrf
            @method('PUT')
            @include('admin.projects.partials.form', ['project' => $project])
            <div class="flex gap-3 pt-2">
                <button class="rounded-lg bg-cyan-400 text-slate-900 px-4 py-2 font-semibold">Update</button>
                <a href="{{ route('admin.projects.index') }}" class="rounded-lg border border-slate-600 px-4 py-2 font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
