@php
    $project = $project ?? null;
@endphp

@if($errors->any())
    <div class="rounded-lg bg-red-500/20 border border-red-400/40 px-4 py-3 text-red-200">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label class="text-sm text-cyan-100">Title</label>
    <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}" required class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
</div>
<div>
    <label class="text-sm text-cyan-100">Excerpt</label>
    <input type="text" name="excerpt" value="{{ old('excerpt', $project->excerpt ?? '') }}" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
</div>
<div>
    <label class="text-sm text-cyan-100">Description</label>
    <textarea name="description" rows="4" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">{{ old('description', $project->description ?? '') }}</textarea>
</div>
<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm text-cyan-100">Tech Stack (comma separated)</label>
        <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack ?? '') }}" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
    </div>
    <div>
        <label class="text-sm text-cyan-100">Image URL</label>
        <input type="url" name="image_url" value="{{ old('image_url', $project->image_url ?? '') }}" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
    </div>
</div>
<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm text-cyan-100">Live Project URL</label>
        <input type="url" name="project_url" value="{{ old('project_url', $project->project_url ?? '') }}" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
    </div>
    <div>
        <label class="text-sm text-cyan-100">GitHub URL</label>
        <input type="url" name="github_url" value="{{ old('github_url', $project->github_url ?? '') }}" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
    </div>
</div>
<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm text-cyan-100">Sort Order</label>
        <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="mt-1 w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2">
    </div>
    <div class="flex items-end gap-6 pb-2">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured ?? false) ? 'checked' : '' }}>
            Featured
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="publish_now" value="1" {{ old('publish_now', isset($project) && $project->published_at ? true : false) ? 'checked' : '' }}>
            Publish
        </label>
        @if(isset($project) && $project->published_at)
            <label class="inline-flex items-center gap-2 text-sm text-red-200">
                <input type="checkbox" name="unpublish" value="1">
                Unpublish
            </label>
        @endif
    </div>
</div>
