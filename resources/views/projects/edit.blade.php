@extends('layouts.app')
@section('title', 'Edit Website — ' . $project->business_name)

@section('content')
@php $sections = $project->sections ?? []; @endphp

<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-lg">{{ $project->business_name }}</h1>
            <p class="text-xs text-slate-500">
                Status: <span class="uppercase font-semibold">{{ $project->status }}</span>
                @if($project->status === 'published')
                    · Public URL: <a href="{{ route('projects.public', $project->slug) }}" target="_blank" class="text-indigo-600 underline">/s/{{ $project->slug }}</a>
                @endif
            </p>
        </div>

        <div class="flex items-center gap-3">
            @if($project->status === 'published')
                <a href="{{ route('projects.public', $project->slug) }}" target="_blank"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium hover:bg-slate-50">
                    View Live Site
                </a>
            @endif
            <form method="POST" action="{{ route('projects.publish', $project) }}">
                @csrf
                <button class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
                    Publish to Public URL
                </button>
            </form>
        </div>
    </div>

    @foreach(['hero', 'about', 'services', 'gallery', 'contact'] as $key)
        @if(isset($sections[$key]))
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                    <h2 class="font-bold text-base uppercase tracking-wide text-slate-700">{{ $key }} Section</h2>

                    <form method="POST" action="{{ route('projects.sections.regenerate', [$project, $key]) }}" class="flex items-center gap-2">
                        @csrf
                        <input type="text" name="instruction" placeholder="e.g., Make tone warmer..."
                               class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs w-48">
                        <button class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-medium">
                            Regenerate Section
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('projects.sections.update', [$project, $key]) }}" class="space-y-4">
                    @csrf
                    @foreach($sections[$key] as $field => $value)
                        @if(is_string($value))
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1 capitalize">{{ str_replace('_', ' ', $field) }}</label>
                                @if(strlen($value) > 90)
                                    <textarea name="data[{{ $field }}]" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $value }}</textarea>
                                @else
                                    <input type="text" name="data[{{ $field }}]" value="{{ $value }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                @endif
                            </div>
                        @elseif(is_array($value) && $field === 'items')
                            <div class="space-y-3">
                                <label class="block text-xs font-medium text-slate-600">Items / Services</label>
                                @foreach($value as $i => $item)
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 p-3 rounded-lg bg-slate-50 border border-slate-200">
                                        <input type="text" name="data[items][{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" placeholder="Title" class="rounded border-slate-300 border px-2.5 py-1.5 text-sm">
                                        <input type="text" name="data[items][{{ $i }}][price]" value="{{ $item['price'] ?? '' }}" placeholder="Price" class="rounded border-slate-300 border px-2.5 py-1.5 text-sm">
                                        <input type="text" name="data[items][{{ $i }}][description]" value="{{ $item['description'] ?? '' }}" placeholder="Description" class="rounded border-slate-300 border px-2.5 py-1.5 text-sm">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach

                    <div class="pt-2">
                        <button class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium">
                            Save {{ ucfirst($key) }} Changes
                        </button>
                    </div>
                </form>
            </div>
        @endif
    @endforeach
</div>
@endsection