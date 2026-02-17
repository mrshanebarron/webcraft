@extends('layouts.public')

@section('content')
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">Our Work</p>
            <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white mb-4">Case studies & projects.</h1>
            <p class="text-gray-400 text-lg">Real results for real businesses. Every project here moved the needle for our clients.</p>
        </div>
    </div>
</section>

{{-- Filter --}}
<section class="pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ filter: 'all' }">
        <div class="flex flex-wrap gap-3 mb-12">
            <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-electric-600 text-white' : 'bg-midnight-800 text-gray-400 hover:text-white'" class="px-5 py-2 rounded-lg text-sm font-medium transition">All</button>
            @foreach($categories as $cat)
            <button @click="filter = '{{ $cat }}'" :class="filter === '{{ $cat }}' ? 'bg-electric-600 text-white' : 'bg-midnight-800 text-gray-400 hover:text-white'" class="px-5 py-2 rounded-lg text-sm font-medium transition">{{ ucwords(str_replace('-', ' ', $cat)) }}</button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}" x-show="filter === 'all' || filter === '{{ $project->category }}'" x-transition class="group relative bg-midnight-800 rounded-2xl overflow-hidden border border-midnight-700 hover:border-midnight-600 transition-all duration-300">
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-xs font-medium text-electric-400 uppercase tracking-wider">{{ str_replace('-', ' ', $project->category) }}</span>
                        <span class="w-1 h-1 bg-gray-600 rounded-full"></span>
                        <span class="text-xs text-gray-500">{{ $project->client_name }}</span>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white group-hover:text-electric-400 transition mb-2">{{ $project->title }}</h3>
                    <p class="text-gray-400 text-sm line-clamp-2">{{ $project->description }}</p>
                    @if($project->technologies)
                    <div class="flex flex-wrap gap-2 mt-4">
                        @foreach(array_slice($project->technologies, 0, 4) as $tech)
                        <span class="px-2.5 py-1 bg-midnight-700 text-gray-400 text-xs rounded-md">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 bg-midnight-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl font-bold text-white mb-4">Want to see your project here?</h2>
        <p class="text-gray-400 mb-8">Let's talk about what we can build together.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-electric-600 text-white font-semibold rounded-xl hover:bg-electric-500 transition">Start a Project</a>
    </div>
</section>
@endsection
