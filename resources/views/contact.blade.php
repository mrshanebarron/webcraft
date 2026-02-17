@extends('layouts.public')

@section('content')
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-electric-500 text-sm font-semibold tracking-widest uppercase mb-3">Contact</p>
            <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white mb-4">Let's build something together.</h1>
            <p class="text-gray-400 text-lg">Tell us about your project and we'll get back to you within 24 hours.</p>
        </div>
    </div>
</section>

<section class="pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2">
                <form action="{{ route('inquiries.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Name *</label>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}"
                                   class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-electric-500 focus:ring-electric-500">
                            @error('name')<p class="text-coral-400 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email *</label>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                   class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-electric-500 focus:ring-electric-500">
                            @error('email')<p class="text-coral-400 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="company" class="block text-sm font-medium text-gray-400 mb-2">Company</label>
                            <input type="text" name="company" id="company" value="{{ old('company') }}"
                                   class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-electric-500 focus:ring-electric-500">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-400 mb-2">Phone</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                   class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-electric-500 focus:ring-electric-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="service_id" class="block text-sm font-medium text-gray-400 mb-2">Service Interested In</label>
                            <select name="service_id" id="service_id"
                                    class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white focus:border-electric-500 focus:ring-electric-500">
                                <option value="">General inquiry</option>
                                @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ old('service_id', request('service')) == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="budget_range" class="block text-sm font-medium text-gray-400 mb-2">Budget Range</label>
                            <select name="budget_range" id="budget_range"
                                    class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white focus:border-electric-500 focus:ring-electric-500">
                                <option value="">Select budget</option>
                                <option value="Under $3,000" {{ old('budget_range') == 'Under $3,000' ? 'selected' : '' }}>Under $3,000</option>
                                <option value="$3,000 - $5,000" {{ old('budget_range') == '$3,000 - $5,000' ? 'selected' : '' }}>$3,000 - $5,000</option>
                                <option value="$5,000 - $10,000" {{ old('budget_range') == '$5,000 - $10,000' ? 'selected' : '' }}>$5,000 - $10,000</option>
                                <option value="$10,000 - $25,000" {{ old('budget_range') == '$10,000 - $25,000' ? 'selected' : '' }}>$10,000 - $25,000</option>
                                <option value="$25,000+" {{ old('budget_range') == '$25,000+' ? 'selected' : '' }}>$25,000+</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-400 mb-2">Tell us about your project *</label>
                        <textarea name="message" id="message" rows="6" required
                                  class="w-full bg-midnight-800 border border-midnight-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-electric-500 focus:ring-electric-500"
                                  placeholder="What are you building? What problem are you solving? Any specific requirements or timeline?">{{ old('message') }}</textarea>
                        @error('message')<p class="text-coral-400 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="px-8 py-4 bg-electric-600 text-white font-semibold rounded-xl hover:bg-electric-500 transition">
                        Send Message
                    </button>
                </form>
            </div>

            <div class="space-y-8">
                <div class="p-8 bg-midnight-800 rounded-2xl border border-midnight-700">
                    <h3 class="font-display text-lg font-bold text-white mb-6">Get in Touch</h3>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-electric-600/10 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-electric-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            </div>
                            <div>
                                <p class="text-white font-medium text-sm">Email</p>
                                <p class="text-gray-400 text-sm">hello@webcraft.studio</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-electric-600/10 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-electric-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            </div>
                            <div>
                                <p class="text-white font-medium text-sm">Phone</p>
                                <p class="text-gray-400 text-sm">(555) 987-6543</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-electric-600/10 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-electric-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-white font-medium text-sm">Office</p>
                                <p class="text-gray-400 text-sm">Level 3, 180 Flinders St<br>Melbourne VIC 3000</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="p-6 bg-midnight-900 rounded-2xl border border-midnight-800">
                    <h4 class="text-white font-semibold text-sm mb-2">Response Time</h4>
                    <p class="text-gray-400 text-sm">We typically respond within 24 hours on business days. For urgent requests, give us a call.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
