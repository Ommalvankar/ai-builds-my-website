@extends('layouts.app')
@section('title', 'Create Your Business Website')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-8" x-data="{ loading: false }">
    <h1 class="text-2xl font-bold mb-2">Turn what you have into a live website</h1>
    <p class="text-slate-600 text-sm mb-6">
        Share any mix of your business name, links, PDFs, price lists, or photos. We verify every fact before publishing—never inventing details.
    </p>

    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" @submit="loading = true" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Business Name *</label>
                <input type="text" name="business_name" required placeholder="e.g., Krishna Sweets"
                       value="{{ old('business_name') }}"
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">City *</label>
                <input type="text" name="city" required placeholder="e.g., Mumbai"
                       value="{{ old('city') }}"
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Google Business or Social Media Links (one per line)</label>
            <textarea name="links" rows="3" placeholder="https://maps.google.com/...&#10;https://www.instagram.com/yourbusiness"
                      class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('links') }}</textarea>
            <p class="text-xs text-slate-500 mt-1">If Instagram/Facebook blocks direct scraping, we automatically fall back to public search.</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Price List, Services, or Notes</label>
            <textarea name="notes" rows="4" placeholder="Paste menu items, pricing, timings, phone number, or services..."
                      class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('notes') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Upload PDFs (Brochure, Menu, Price List)</label>
                <input type="file" name="pdfs[]" multiple accept="application/pdf"
                       class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Upload Business Photos</label>
                <input type="file" name="photos[]" multiple accept="image/*"
                       class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
        </div>

        <button type="submit" :disabled="loading"
                class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white font-medium rounded-lg text-sm transition">
            <span x-show="!loading">Analyze Sources & Build Website</span>
            <span x-show="loading">Reading files, verifying facts & checking for conflicts...</span>
        </button>
    </form>
</div>
@endsection