<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'WebCraft Studio — Digital Experiences That Convert' }}</title>
    <meta name="description" content="{{ $description ?? 'We design and build websites, brands, and digital products that look stunning and drive real results.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|syne:600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-midnight-950 text-gray-300 antialiased font-sans" x-data="{ mobileOpen: false }">

    {{-- Nav --}}
    <nav class="fixed top-0 inset-x-0 z-50 transition-all duration-300" x-data="{ scrolled: false }"
         x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)">
        <div :class="scrolled ? 'bg-midnight-950/95 backdrop-blur-md border-b border-midnight-800' : ''" class="transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-electric-500 rounded-lg flex items-center justify-center">
                            <span class="font-display font-extrabold text-white text-sm">W</span>
                        </div>
                        <span class="font-display font-bold text-white text-lg tracking-tight">WebCraft</span>
                    </a>

                    <div class="hidden md:flex items-center gap-8">
                        <a href="{{ route('projects.index') }}" class="text-sm font-medium text-gray-400 hover:text-white transition">Work</a>
                        <a href="{{ route('services.index') }}" class="text-sm font-medium text-gray-400 hover:text-white transition">Services</a>
                        <a href="{{ route('about') }}" class="text-sm font-medium text-gray-400 hover:text-white transition">About</a>
                        <a href="{{ route('contact') }}" class="px-5 py-2.5 bg-electric-600 text-white text-sm font-semibold rounded-lg hover:bg-electric-500 transition">Start a Project</a>
                    </div>

                    <button @click="mobileOpen = !mobileOpen" class="md:hidden text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-cloak x-transition class="md:hidden bg-midnight-900 border-b border-midnight-800">
            <div class="px-4 py-6 space-y-4">
                <a href="{{ route('projects.index') }}" class="block text-gray-300 hover:text-white">Work</a>
                <a href="{{ route('services.index') }}" class="block text-gray-300 hover:text-white">Services</a>
                <a href="{{ route('about') }}" class="block text-gray-300 hover:text-white">About</a>
                <a href="{{ route('contact') }}" class="block px-5 py-2.5 bg-electric-600 text-white text-sm font-semibold rounded-lg text-center">Start a Project</a>
            </div>
        </div>
    </nav>

    {{-- Flash --}}
    @if(session('success'))
    <div class="fixed top-24 right-6 z-50 bg-green-900/90 border border-green-700 text-green-200 px-6 py-3 rounded-lg text-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
        {{ session('success') }}
    </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-midnight-900 border-t border-midnight-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-electric-500 rounded-lg flex items-center justify-center">
                            <span class="font-display font-extrabold text-white text-sm">W</span>
                        </div>
                        <span class="font-display font-bold text-white text-lg">WebCraft</span>
                    </div>
                    <p class="text-gray-500 text-sm max-w-md leading-relaxed">We design and build digital experiences that look stunning and drive real business results. No templates. No shortcuts. Just craft.</p>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Navigation</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('projects.index') }}" class="text-gray-500 hover:text-white transition">Work</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-gray-500 hover:text-white transition">Services</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-500 hover:text-white transition">About</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-500 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Get in Touch</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li>hello@webcraft.studio</li>
                        <li>(555) 987-6543</li>
                        <li>Melbourne, Australia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-midnight-800 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-600">&copy; {{ date('Y') }} WebCraft Studio. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="text-gray-600 hover:text-electric-500 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-electric-500 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-electric-500 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
