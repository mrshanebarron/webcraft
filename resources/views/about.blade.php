@extends('layouts.public')

@section('content')
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">About Us</p>
            <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white mb-6">A small team doing big work.</h1>
            <p class="text-gray-400 text-lg leading-relaxed">
                We're a Melbourne-based studio of designers and developers who believe the web should be better. Not just functional — beautiful, fast, and built to last.
            </p>
        </div>
    </div>
</section>

{{-- Story --}}
<section class="pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="rounded-2xl overflow-hidden border border-midnight-800">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80" alt="Team working" class="w-full aspect-[4/3] object-cover">
            </div>
            <div class="space-y-6">
                <h2 class="font-display text-3xl font-bold text-white">Started in a garage. Still building like it matters.</h2>
                <p class="text-gray-400 leading-relaxed">
                    WebCraft started in 2017 when our founder, Alex, got tired of seeing businesses stuck with mediocre websites. The kind that look like everything else. The kind that don't actually do anything.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    We built a different kind of studio. One where designers code and developers design. Where every project gets the same obsessive attention, whether it's a landing page or a full platform. Where we measure success by our clients' results, not our portfolio's aesthetics.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    Eight years and 150+ projects later, we're still small by choice. Every client works directly with senior team members. No account managers. No junior devs cutting corners. Just people who genuinely care about the craft.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-24 bg-midnight-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-display text-3xl font-bold text-white mb-4">How we work.</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">These aren't buzzwords on a wall. They're the principles that shape every decision we make.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                <div class="w-12 h-12 bg-coral-500/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-coral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-white mb-3">Craft Over Speed</h3>
                <p class="text-gray-400 text-sm leading-relaxed">We don't rush. Every pixel, every line of code, every interaction is deliberate. Fast delivery and quality aren't mutually exclusive — they just require better processes.</p>
            </div>

            <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                <div class="w-12 h-12 bg-electric-500/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-white mb-3">Results, Not Awards</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Beautiful design means nothing if it doesn't move the business forward. We optimize for conversions, engagement, and growth — not Dribbble likes.</p>
            </div>

            <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/></svg>
                </div>
                <h3 class="font-display text-lg font-bold text-white mb-3">Radical Transparency</h3>
                <p class="text-gray-400 text-sm leading-relaxed">No surprises. You see our process, our progress, and our reasoning. If something isn't working, we say so. Trust is built through honesty, not spin.</p>
            </div>
        </div>
    </div>
</section>

{{-- Team --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">The Team</p>
            <h2 class="font-display text-3xl font-bold text-white">The people behind the pixels.</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($team as $member)
            <div class="group text-center">
                <div class="relative mb-6 rounded-2xl overflow-hidden border border-midnight-800 group-hover:border-midnight-600 transition">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full aspect-square object-cover group-hover:scale-105 transition-transform duration-500">
                    @if($member->social_links)
                    <div class="absolute inset-0 bg-midnight-950/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4">
                        @foreach($member->social_links as $platform => $url)
                        <a href="{{ $url }}" class="w-10 h-10 bg-midnight-800 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-electric-600 transition">
                            <span class="text-xs font-bold uppercase">{{ substr($platform, 0, 2) }}</span>
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
                <h3 class="font-display text-lg font-bold text-white">{{ $member->name }}</h3>
                <p class="text-electric-400 text-sm mb-3">{{ $member->role }}</p>
                <p class="text-gray-500 text-sm leading-relaxed">{{ Str::limit($member->bio, 100) }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 bg-midnight-900 border-t border-midnight-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl font-bold text-white mb-4">Want to work with us?</h2>
        <p class="text-gray-400 mb-8">We're always looking for interesting projects and great people.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-electric-600 text-white font-semibold rounded-xl hover:bg-electric-500 transition">Get in Touch</a>
    </div>
</section>
@endsection
