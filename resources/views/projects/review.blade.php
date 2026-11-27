@extends('layouts.app')
@section('title', 'Verify Details — ' . $project->business_name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h1 class="text-xl font-bold mb-1">Quick Check Before We Build</h1>
        <p class="text-sm text-slate-600 mb-4">
            We follow a strict rule: <strong>never guess or invent facts</strong>. Please confirm the details below for <strong>{{ $project->business_name }} ({{ $project->city }})</strong>.
        </p>

        <div class="mb-6">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Sources Checked</h2>
            <div class="space-y-2">
                @forelse($project->sources as $source)
                    <div class="flex items-start justify-between gap-3 text-sm p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <div>
                            <span class="font-medium">{{ $source->label }}</span>
                            <span class="text-xs text-slate-500 ml-1">({{ strtoupper($source->type) }})</span>
                            @if($source->note)
                                <p class="text-xs text-amber-700 mt-0.5">{{ $source->note }}</p>
                            @endif
                        </div>
                        <span class="px-2 py-0.5 rounded text-xs font-medium
                            {{ $source->status === 'parsed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $source->status }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Using public web search for {{ $project->business_name }} in {{ $project->city }}.</p>
                @endforelse
            </div>
        </div>

        <form method="POST" action="{{ route('projects.resolve', $project) }}" class="space-y-6">
            @csrf

            @if(count($project->candidate_businesses ?? []) > 1)
                <div class="p-4 rounded-lg bg-indigo-50 border border-indigo-200 space-y-3">
                    <h3 class="font-semibold text-indigo-950 text-sm">
                        We found multiple businesses named "{{ $project->business_name }}" in {{ $project->city }}. Which one is yours?
                    </h3>
                    @foreach($project->candidate_businesses as $idx => $biz)
                        <label class="flex items-start gap-2.5 p-2.5 bg-white rounded border border-indigo-100 cursor-pointer text-sm">
                            <input type="radio" name="selected_business_address" value="{{ $biz['address'] ?? '' }}" {{ $idx === 0 ? 'checked' : '' }} class="mt-1">
                            <div>
                                <div class="font-medium">{{ $biz['name'] ?? $project->business_name }}</div>
                                <div class="text-xs text-slate-600">{{ $biz['address'] ?? 'Address not listed' }} · {{ $biz['category'] ?? '' }}</div>
                                @if(!empty($biz['summary']))
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $biz['summary'] }}</div>
                                @endif
                            </div>
                        </label>
                    @endforeach
                    <label class="flex items-center gap-2 text-xs text-slate-700">
                        <input type="radio" name="selected_business_address" value="">
                        <span>None of these — use only my uploaded files/notes</span>
                    </label>
                </div>
            @endif

            @foreach($project->conflicts as $conflict)
                <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 space-y-2.5">
                    <label class="block font-semibold text-amber-950 text-sm">{{ $conflict->question }}</label>

                    @if(!empty($conflict->options))
                        <div class="space-y-1.5">
                            @foreach($conflict->options as $opt)
                                <label class="flex items-center gap-2 text-sm bg-white px-3 py-2 rounded border border-amber-200 cursor-pointer">
                                    <input type="radio" name="conflict_{{ $conflict->id }}" value="{{ $opt }}">
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <input type="text" name="conflict_custom_{{ $conflict->id }}"
                           placeholder="Or type the exact {{ $conflict->field }} here (leave blank to omit)..."
                           class="w-full rounded-lg border-amber-300 border px-3 py-2 text-sm bg-white">
                </div>
            @endforeach

            <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg text-sm">
                Confirm Facts & Generate Website
            </button>
        </form>
    </div>
</div>
@endsection