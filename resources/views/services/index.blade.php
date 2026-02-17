@extends('layouts.public')

@section('content')
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">Services</p>
            <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white mb-4">Everything you need to win online.</h1>
            <p class="text-gray-400 text-lg">From first concept to final deployment, we handle the full stack of digital services.</p>
        </div>
    </div>
</section>

<section class="pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-8">
            @foreach($services as $index => $service)
            <a href="{{ route('services.show', $service) }}" class="group block bg-midnight-900 rounded-2xl border border-midnight-800 hover:border-electric-600/30 overflow-hidden transition-all duration-300">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-0">
                    <div class="lg:col-span-2">
                        <img src="{{ $service->image }}" alt="{{ $service->name }}" class="w-full h-64 lg:h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="lg:col-span-3 p-8 lg:p-10 flex flex-col justify-center">
                        <div class="flex items-center gap-4 mb-4">
                            <span class="text-5xl font-display font-extrabold text-midnight-700 group-hover:text-midnight-600 transition">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h2 class="font-display text-2xl font-bold text-white group-hover:text-electric-400 transition">{{ $service->name }}</h2>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-6">{{ $service->description }}</p>
                        @if($service->features)
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach(array_slice($service->features, 0, 4) as $feature)
                            <span class="px-3 py-1 bg-midnight-800 text-gray-500 text-xs rounded-md">{{ $feature }}</span>
                            @endforeach
                        </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <span class="text-electric-400 font-semibold">{{ $service->price_range }}</span>
                            <span class="text-sm text-gray-500 group-hover:text-electric-400 transition">Learn more &rarr;</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 bg-midnight-900 border-t border-midnight-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl font-bold text-white mb-4">Not sure what you need?</h2>
        <p class="text-gray-400 mb-8">Book a free consultation and we'll help you figure out the best path forward.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-electric-600 text-white font-semibold rounded-xl hover:bg-electric-500 transition">Book a Free Consultation</a>
    </div>
</section>
@endsection
