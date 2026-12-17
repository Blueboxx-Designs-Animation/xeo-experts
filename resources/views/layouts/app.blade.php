<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'XEO Experts - Recruitment, Staffing & Business Support Services')">
    <title>@yield('title', 'XEO Experts') | XEO Experts</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-800">

    {{-- Header --}}
    <header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenu: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-700 tracking-tight">
                    XEO<span class="text-gray-900">Experts</span>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('home') ? 'text-indigo-600' : 'text-gray-700' }}">Home</a>
                    <a href="{{ route('about') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('about') ? 'text-indigo-600' : 'text-gray-700' }}">About</a>

                    <div class="relative group">
                        <a href="{{ route('services') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('services*') ? 'text-indigo-600' : 'text-gray-700' }}">Services</a>
                        <div class="absolute left-0 top-full pt-2 hidden group-hover:block z-50">
                            <div class="bg-white shadow-lg rounded-lg border p-3 w-64 grid gap-1">
                                <a href="{{ route('services.full-cycle-recruitment') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Full Cycle Recruitment</a>
                                <a href="{{ route('services.candidate-sourcing') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Candidate Sourcing</a>
                                <a href="{{ route('services.candidate-mapping') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Candidate / Market Mapping</a>
                                <a href="{{ route('services.virtual-assistance') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Virtual Assistance</a>
                                <a href="{{ route('services.customer-service') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Customer Service</a>
                                <a href="{{ route('services.lead-generation') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Lead Generation</a>
                                <a href="{{ route('services.administrative-support') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Administrative Support</a>
                                <a href="{{ route('services.cv-formatting') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">CV Formatting</a>
                                <a href="{{ route('services.payroll-solutions') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 text-sm text-gray-700">Payroll Solutions</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('industries') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('industries') ? 'text-indigo-600' : 'text-gray-700' }}">Industries</a>
                    <a href="{{ route('jobs') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('jobs*') ? 'text-indigo-600' : 'text-gray-700' }}">Jobs</a>
                    <a href="{{ route('contact') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('contact') ? 'text-indigo-600' : 'text-gray-700' }}">Contact</a>
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                        Get Started
                    </a>
                </div>

                {{-- Mobile toggle --}}
                <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-gray-600">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-transition class="md:hidden border-t bg-white px-4 pb-4">
            <nav class="flex flex-col gap-2 pt-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="py-2 text-gray-700 hover:text-indigo-600">Home</a>
                <a href="{{ route('about') }}" class="py-2 text-gray-700 hover:text-indigo-600">About</a>
                <a href="{{ route('services') }}" class="py-2 text-gray-700 hover:text-indigo-600">Services</a>
                <a href="{{ route('industries') }}" class="py-2 text-gray-700 hover:text-indigo-600">Industries</a>
                <a href="{{ route('jobs') }}" class="py-2 text-gray-700 hover:text-indigo-600">Jobs</a>
                <a href="{{ route('contact') }}" class="py-2 text-gray-700 hover:text-indigo-600">Contact</a>
                <a href="{{ route('contact') }}" class="mt-2 inline-flex items-center justify-center px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg">Get Started</a>
            </nav>
        </div>
    </header>

    {{-- Breadcrumbs --}}
    @hasSection('breadcrumbs')
    <div class="bg-gray-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                @yield('breadcrumbs')
            </nav>
        </div>
    </div>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div>
                    <h3 class="text-xl font-bold text-white mb-4">XEO<span class="text-indigo-400">Experts</span></h3>
                    <p class="text-sm leading-relaxed">Your trusted partner in recruitment, staffing and business support services. Connecting talent with opportunity across multiple industries.</p>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Services</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('services.full-cycle-recruitment') }}" class="hover:text-white transition">Full Cycle Recruitment</a></li>
                        <li><a href="{{ route('services.candidate-sourcing') }}" class="hover:text-white transition">Candidate Sourcing</a></li>
                        <li><a href="{{ route('services.candidate-mapping') }}" class="hover:text-white transition">Candidate / Market Mapping</a></li>
                        <li><a href="{{ route('services.virtual-assistance') }}" class="hover:text-white transition">Virtual Assistance</a></li>
                        <li><a href="{{ route('services.lead-generation') }}" class="hover:text-white transition">Lead Generation</a></li>
                        <li><a href="{{ route('services.payroll-solutions') }}" class="hover:text-white transition">Payroll Solutions</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('industries') }}" class="hover:text-white transition">Industries</a></li>
                        <li><a href="{{ route('jobs') }}" class="hover:text-white transition">Browse Jobs</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm">
                        <li>info@xeoexperts.com</li>
                        <li>+971 XX XXX XXXX</li>
                        <li>Dubai, UAE</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} XEO Experts. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
