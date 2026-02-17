@extends('layouts.public')

@section('content')
{{-- Hero --}}
<section class="relative min-h-screen flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-midnight-950 via-midnight-900 to-midnight-950"></div>
        <div class="absolute top-1/4 -left-32 w-96 h-96 bg-electric-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 -right-32 w-96 h-96 bg-coral-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="max-w-4xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-midnight-800/50 border border-midnight-700 rounded-full mb-8">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-xs text-gray-400 font-medium">Available for new projects</span>
            </div>

            <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white leading-[1.05] mb-6">
                We build websites that<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-400 to-electric-600">actually work.</span>
            </h1>

            <p class="text-lg sm:text-xl text-gray-400 max-w-2xl mb-10 leading-relaxed">
                Not just pretty pixels. Digital experiences engineered to convert visitors into customers, built with the craft and care your brand deserves.
            </p>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-electric-600 text-white font-semibold rounded-xl hover:bg-electric-500 transition group">
                    Start a Project
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('projects.index') }}" class="inline-flex items-center justify-center px-8 py-4 border border-midnight-700 text-gray-300 font-semibold rounded-xl hover:border-midnight-500 hover:text-white transition">
                    View Our Work
                </a>
            </div>
        </div>

        {{-- Stats strip --}}
        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 pt-12 border-t border-midnight-800">
            <div>
                <p class="font-display text-3xl font-bold text-white">150+</p>
                <p class="text-sm text-gray-500 mt-1">Projects Delivered</p>
            </div>
            <div>
                <p class="font-display text-3xl font-bold text-white">8+</p>
                <p class="text-sm text-gray-500 mt-1">Years in Business</p>
            </div>
            <div>
                <p class="font-display text-3xl font-bold text-white">98%</p>
                <p class="text-sm text-gray-500 mt-1">Client Satisfaction</p>
            </div>
            <div>
                <p class="font-display text-3xl font-bold text-white">4.9</p>
                <p class="text-sm text-gray-500 mt-1">Average Rating</p>
            </div>
        </div>
    </div>
</section>

{{-- Featured Work --}}
<section class="py-24 bg-midnight-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-16">
            <div>
                <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">Selected Work</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-white">Projects that moved the needle.</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="hidden sm:inline-flex items-center text-sm text-gray-400 hover:text-white transition group">
                View all projects
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="group relative bg-midnight-800 rounded-2xl overflow-hidden border border-midnight-700 hover:border-midnight-600 transition-all duration-300">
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
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Services --}}
<section class="py-24 bg-midnight-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">What We Do</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-white mb-4">End-to-end digital services.</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">From brand identity to full-stack web applications, we handle every layer of your digital presence.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service) }}" class="group p-8 bg-midnight-900 rounded-2xl border border-midnight-800 hover:border-electric-600/30 transition-all duration-300">
                <div class="w-12 h-12 bg-electric-600/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-electric-600/20 transition">
                    <svg class="w-6 h-6 text-electric-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 003 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-white mb-3 group-hover:text-electric-400 transition">{{ $service->name }}</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">{{ $service->description }}</p>
                <span class="text-electric-500 text-sm font-medium">{{ $service->price_range }} &rarr;</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-24 bg-midnight-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">Client Voices</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-white">What they say about working with us.</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                <div class="flex gap-1 mb-4">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-gray-300 leading-relaxed mb-6">"{{ $testimonial->content }}"</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-electric-600/20 rounded-full flex items-center justify-center">
                        <span class="text-electric-400 font-bold text-sm">{{ collect(explode(' ', $testimonial->client_name))->map(fn($n) => $n[0])->join('') }}</span>
                    </div>
                    <div>
                        <p class="text-white text-sm font-medium">{{ $testimonial->client_name }}</p>
                        <p class="text-gray-500 text-xs">{{ $testimonial->client_title }}, {{ $testimonial->client_company }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 bg-midnight-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white mb-6">Ready to build something great?</h2>
        <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">Tell us about your project and we'll get back to you within 24 hours with a plan of action.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-10 py-4 bg-electric-600 text-white font-semibold rounded-xl hover:bg-electric-500 transition text-lg group">
            Start a Conversation
            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>
@endsection
