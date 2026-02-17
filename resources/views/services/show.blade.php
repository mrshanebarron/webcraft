@extends('layouts.public')

@section('content')
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('services.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-white transition mb-8">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            All Services
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2">
                <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white mb-6">{{ $service->name }}</h1>
                <p class="text-gray-400 text-lg leading-relaxed mb-8">{{ $service->description }}</p>

                @if($service->details)
                <div class="prose prose-invert max-w-none mb-12">
                    <p class="text-gray-400 leading-relaxed">{{ $service->details }}</p>
                </div>
                @endif

                @if($service->features)
                <div>
                    <h2 class="font-display text-2xl font-bold text-white mb-6">What's Included</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($service->features as $feature)
                        <div class="flex items-center gap-3 p-4 bg-midnight-800 rounded-xl border border-midnight-700">
                            <svg class="w-5 h-5 text-electric-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-gray-300 text-sm">{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Process --}}
                <div class="mt-16">
                    <h2 class="font-display text-2xl font-bold text-white mb-8">Our Process</h2>
                    <div class="space-y-6">
                        @foreach([
                            ['Discovery', 'We learn about your business, goals, and audience. Research competitors. Define scope and timeline.'],
                            ['Design', 'Wireframes, mockups, and prototypes. We iterate until every detail is right before writing a line of code.'],
                            ['Development', 'Clean, tested, performant code. Regular check-ins so you see progress throughout the build.'],
                            ['Launch & Support', 'Rigorous QA, smooth deployment, and ongoing support to keep things running perfectly.'],
                        ] as $i => $step)
                        <div class="flex gap-6 p-6 bg-midnight-900 rounded-xl border border-midnight-800">
                            <div class="w-10 h-10 bg-electric-600/10 rounded-lg flex items-center justify-center shrink-0">
                                <span class="text-electric-500 font-display font-bold">{{ $i + 1 }}</span>
                            </div>
                            <div>
                                <h3 class="text-white font-semibold mb-1">{{ $step[0] }}</h3>
                                <p class="text-gray-400 text-sm">{{ $step[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-8">
                <div class="sticky top-28">
                    <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Starting At</p>
                        <p class="font-display text-3xl font-bold text-white mb-6">{{ $service->price_range }}</p>
                        <a href="{{ route('contact') }}?service={{ $service->id }}" class="block w-full py-3 bg-electric-600 text-white font-semibold rounded-xl text-center hover:bg-electric-500 transition">
                            Get a Quote
                        </a>
                        <p class="text-gray-500 text-xs text-center mt-4">Free consultation included. No obligation.</p>
                    </div>

                    <div class="mt-6 p-6 bg-midnight-900 rounded-2xl border border-midnight-800">
                        <h3 class="text-white font-semibold text-sm mb-4">Typical Timeline</h3>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li class="flex justify-between"><span>Discovery</span><span class="text-gray-500">1-2 weeks</span></li>
                            <li class="flex justify-between"><span>Design</span><span class="text-gray-500">2-3 weeks</span></li>
                            <li class="flex justify-between"><span>Development</span><span class="text-gray-500">3-6 weeks</span></li>
                            <li class="flex justify-between"><span>Launch</span><span class="text-gray-500">1 week</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
