<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->business_name }} — {{ $project->city }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
@php $s = $project->sections ?? []; @endphp
<body class="bg-white text-slate-900 antialiased">

    <header class="bg-slate-900 text-white py-20 px-4">
        <div class="max-w-4xl mx-auto text-center space-y-4">
            <p class="text-xs uppercase tracking-widest text-indigo-300">{{ $project->business_name }} · {{ $project->city }}</p>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                {{ $s['hero']['headline'] ?? $project->business_name }}
            </h1>
            @if(!empty($s['hero']['subheadline']))
                <p class="text-slate-300 text-lg max-w-2xl mx-auto">{{ $s['hero']['subheadline'] }}</p>
            @endif
            @if(!empty($s['hero']['cta_text']))
                <div class="pt-4">
                    <a href="#contact" class="inline-block px-6 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 font-medium text-sm">
                        {{ $s['hero']['cta_text'] }}
                    </a>
                </div>
            @endif
        </div>
    </header>

    @if(!empty($s['about']['body']))
        <section class="max-w-4xl mx-auto px-4 py-16 border-b border-slate-100">
            <h2 class="text-2xl font-bold mb-4">{{ $s['about']['heading'] ?? 'About Us' }}</h2>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $s['about']['body'] }}</p>
        </section>
    @endif

    @if(!empty($s['services']['items']))
        <section class="max-w-4xl mx-auto px-4 py-16 border-b border-slate-100">
            <h2 class="text-2xl font-bold mb-6">{{ $s['services']['heading'] ?? 'Our Offerings' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($s['services']['items'] as $item)
                    <div class="p-5 rounded-xl border border-slate-200 bg-slate-50">
                        <div class="flex items-baseline justify-between gap-2 mb-1">
                            <h3 class="font-semibold text-base">{{ $item['title'] ?? '' }}</h3>
                            @if(!empty($item['price']))
                                <span class="text-sm font-bold text-indigo-600">{{ $item['price'] }}</span>
                            @endif
                        </div>
                        @if(!empty($item['description']))
                            <p class="text-sm text-slate-600">{{ $item['description'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if(!empty($project->photos))
        <section class="max-w-4xl mx-auto px-4 py-16 border-b border-slate-100">
            <h2 class="text-2xl font-bold mb-2">{{ $s['gallery']['heading'] ?? 'Gallery' }}</h2>
            @if(!empty($s['gallery']['subtitle']))
                <p class="text-slate-600 text-sm mb-6">{{ $s['gallery']['subtitle'] }}</p>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($project->photos as $photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $project->business_name }}" class="w-full h-56 object-cover rounded-xl border border-slate-200">
                @endforeach
            </div>
        </section>
    @endif

    <footer id="contact" class="bg-slate-50 py-16 px-4">
        <div class="max-w-4xl mx-auto space-y-3">
            <h2 class="text-2xl font-bold">{{ $s['contact']['heading'] ?? 'Contact Us' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-700 pt-2">
                @if(!empty($s['contact']['phone']))
                    <div><strong>Phone:</strong> {{ $s['contact']['phone'] }}</div>
                @endif
                @if(!empty($s['contact']['email']))
                    <div><strong>Email:</strong> {{ $s['contact']['email'] }}</div>
                @endif
                @if(!empty($s['contact']['address']))
                    <div><strong>Address:</strong> {{ $s['contact']['address'] }}</div>
                @endif
                @if(!empty($s['contact']['hours']))
                    <div><strong>Hours:</strong> {{ $s['contact']['hours'] }}</div>
                @endif
            </div>
            <p class="text-xs text-slate-400 pt-8">Built with AI Builds My Website</p>
        </div>
    </footer>

</body>
</html>