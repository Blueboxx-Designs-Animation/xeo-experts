@extends('layouts.app')

@section('title', 'Recruitment, Staffing & Business Support')
@section('meta_description', 'XEO Experts provides full-cycle recruitment, staffing and business support services across IT, Finance, Telecommunications and more.')

@section('content')

{{-- Hero --}}
<section class="relative bg-gradient-to-br from-indigo-700 via-indigo-800 to-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">
                Find the Right <span class="text-indigo-300">Talent</span>,<br> Build the Right <span class="text-indigo-300">Team</span>
            </h1>
            <p class="mt-6 text-lg text-indigo-100 leading-relaxed max-w-2xl">
                XEO Experts connects businesses with top-tier professionals through end-to-end recruitment, staffing and business support solutions.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('jobs') }}" class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-indigo-50 transition">Browse Jobs</a>
                <a href="{{ route('contact') }}" class="px-6 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white/10 transition">Contact Us</a>
            </div>
        </div>
    </div>
</section>

{{-- Job Search Bar --}}
<section class="bg-white -mt-8 relative z-10">
    <div class="max-w-5xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow-xl p-6 border">
            <form action="{{ route('jobs') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="keyword" placeholder="Job title or keyword" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <input type="text" name="location" placeholder="Location" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <select name="category" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-gray-600">
                    <option value="">All Categories</option>
                    <option>IT & Software</option>
                    <option>Technology</option>
                    <option>Accounting / Finance</option>
                    <option>Telecommunications</option>
                    <option>Design & Multimedia</option>
                    <option>Human Resource</option>
                </select>
                <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Search Jobs</button>
            </form>
        </div>
    </div>
</section>

{{-- Services Overview --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <h2 class="text-3xl font-bold text-gray-900">Our Services</h2>
            <p class="mt-4 text-gray-600">Comprehensive recruitment and business support solutions tailored to your needs.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $services = [
                ['Full Cycle Recruitment', 'End-to-end 360-degree recruitment from sourcing to placement.', 'services.full-cycle-recruitment'],
                ['Candidate Sourcing', 'Targeted talent sourcing to find the best candidates for your roles.', 'services.candidate-sourcing'],
                ['Candidate / Market Mapping', 'Executive search, candidate and market intelligence mapping.', 'services.candidate-mapping'],
                ['Virtual Assistance', 'Professional virtual assistant and operational support services.', 'services.virtual-assistance'],
                ['Customer Service', 'Voice and non-voice customer support outsourcing.', 'services.customer-service'],
                ['Lead Generation', 'Prospect research, data enrichment and lead generation.', 'services.lead-generation'],
                ['Administrative Support', 'Data entry, back-office and administrative support.', 'services.administrative-support'],
                ['CV Formatting', 'Professional CV formatting and resume preparation.', 'services.cv-formatting'],
                ['Payroll Solutions', 'Outsourced payroll processing and compliance.', 'services.payroll-solutions'],
            ];
            @endphp

            @foreach($services as [$title, $desc, $route])
            <a href="{{ route($route) }}" class="group block bg-white border rounded-xl p-6 hover:shadow-lg hover:border-indigo-200 transition">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 group-hover:text-indigo-600 transition">{{ $title }}</h3>
                <p class="mt-2 text-sm text-gray-600">{{ $desc }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Job Categories --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <h2 class="text-3xl font-bold text-gray-900">Job Categories</h2>
            <p class="mt-4 text-gray-600">Explore opportunities across diverse industries and sectors.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach(['IT & Software', 'Technology', 'Accounting / Finance', 'Telecommunications', 'Design & Multimedia', 'Human Resource'] as $cat)
            <a href="{{ route('jobs', ['category' => $cat]) }}" class="bg-white border rounded-xl p-6 text-center hover:shadow-md hover:border-indigo-200 transition">
                <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">{{ $cat }}</h3>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Why Choose XEO Experts?</h2>
                <p class="mt-4 text-gray-600">We deliver tailored solutions that drive real business outcomes, backed by deep industry expertise and a commitment to quality.</p>

                <div class="mt-8 space-y-6">
                    @foreach([
                        ['Industry Expertise', 'Deep knowledge across IT, Finance, Telecoms and more.'],
                        ['End-to-End Solutions', 'From sourcing to placement and beyond — we handle it all.'],
                        ['Quality Talent', 'Rigorous screening to ensure top-quality candidates.'],
                        ['Dedicated Support', 'A committed team that acts as an extension of yours.'],
                    ] as [$t, $d])
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $t }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $d }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-gradient-to-br from-indigo-100 to-indigo-50 rounded-2xl p-12 flex items-center justify-center">
                <div class="text-center">
                    <div class="text-6xl font-extrabold text-indigo-600">500+</div>
                    <p class="mt-2 text-gray-700 font-medium">Successful Placements</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="bg-indigo-700 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold">Ready to Find Your Next Opportunity?</h2>
        <p class="mt-4 text-indigo-100">Whether you're hiring or looking for your next role, XEO Experts is here to help.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('jobs') }}" class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-indigo-50 transition">Browse Jobs</a>
            <a href="{{ route('contact') }}" class="px-6 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white/10 transition">Get in Touch</a>
        </div>
    </div>
</section>

@endsection
