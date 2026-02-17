@extends('layouts.public')

@section('content')
{{-- Hero --}}
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-white transition mb-8">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Work
        </a>

        <div class="flex items-center gap-3 mb-4">
            <span class="text-xs font-medium text-electric-400 uppercase tracking-wider">{{ str_replace('-', ' ', $project->category) }}</span>
            <span class="w-1 h-1 bg-gray-600 rounded-full"></span>
            <span class="text-xs text-gray-500">{{ $project->client_name }}</span>
        </div>

        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white mb-6">{{ $project->title }}</h1>
        <p class="text-gray-400 text-lg max-w-3xl">{{ $project->description }}</p>

        @if($project->technologies)
        <div class="flex flex-wrap gap-2 mt-8">
            @foreach($project->technologies as $tech)
            <span class="px-3 py-1.5 bg-midnight-800 border border-midnight-700 text-gray-400 text-sm rounded-lg">{{ $tech }}</span>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- Hero Image --}}
<section class="pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl overflow-hidden border border-midnight-800">
            <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full aspect-[21/9] object-cover">
        </div>
    </div>
</section>

{{-- Case Study Content --}}
<section class="pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2 space-y-12">
                @if($project->challenge)
                <div>
                    <h2 class="font-display text-2xl font-bold text-white mb-4">The Challenge</h2>
                    <p class="text-gray-400 leading-relaxed">{{ $project->challenge }}</p>
                </div>
                @endif

                @if($project->solution)
                <div>
                    <h2 class="font-display text-2xl font-bold text-white mb-4">Our Solution</h2>
                    <p class="text-gray-400 leading-relaxed">{{ $project->solution }}</p>
                </div>
                @endif

                @if($project->results)
                <div>
                    <h2 class="font-display text-2xl font-bold text-white mb-4">The Results</h2>
                    <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                        <p class="text-gray-300 leading-relaxed">{{ $project->results }}</p>
                    </div>
                </div>
                @endif

                {{-- Testimonial --}}
                @if($project->testimonials->count())
                <div class="p-8 bg-gradient-to-br from-electric-600/10 to-midnight-800 rounded-2xl border border-electric-600/20">
                    @php $t = $project->testimonials->first(); @endphp
                    <div class="flex gap-1 mb-4">
                        @for($i = 0; $i < $t->rating; $i++)
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">"{{ $t->content }}"</p>
                    <p class="text-white font-medium">{{ $t->client_name }}</p>
                    <p class="text-gray-500 text-sm">{{ $t->client_title }}, {{ $t->client_company }}</p>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-8">
                <div class="p-6 bg-midnight-800 rounded-2xl border border-midnight-700 space-y-6">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Client</p>
                        <p class="text-white font-medium">{{ $project->client_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Category</p>
                        <p class="text-white font-medium">{{ ucwords(str_replace('-', ' ', $project->category)) }}</p>
                    </div>
                    @if($project->url)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Live URL</p>
                        <a href="{{ $project->url }}" class="text-electric-400 hover:text-electric-300 text-sm transition" target="_blank">Visit Site &rarr;</a>
                    </div>
                    @endif
                </div>

                <a href="{{ route('contact') }}" class="block p-6 bg-electric-600 rounded-2xl text-center hover:bg-electric-500 transition">
                    <p class="text-white font-semibold mb-1">Want similar results?</p>
                    <p class="text-electric-200 text-sm">Start a project with us &rarr;</p>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Related --}}
@if($related->count())
<section class="py-16 bg-midnight-900 border-t border-midnight-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-bold text-white mb-8">More {{ ucwords(str_replace('-', ' ', $project->category)) }} Projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($related as $r)
            <a href="{{ route('projects.show', $r) }}" class="group bg-midnight-800 rounded-2xl overflow-hidden border border-midnight-700 hover:border-midnight-600 transition">
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ $r->image }}" alt="{{ $r->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="font-display text-lg font-bold text-white group-hover:text-electric-400 transition">{{ $r->title }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ $r->client_name }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
