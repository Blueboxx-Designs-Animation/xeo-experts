@extends('layouts.app')
@section('title', 'Industries & Sectors')
@section('meta_description', 'XEO Experts serves IT, Finance, Telecommunications, HR, Design and more.')
@section('breadcrumbs') <span class="mx-2">/</span> <span class="text-gray-700">Industries</span> @endsection

@section('content')
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-14">
            <h1 class="text-4xl font-bold text-gray-900">Industries We Serve</h1>
            <p class="mt-4 text-lg text-gray-600">XEO Experts provides recruitment and business support services across a wide range of industries and sectors.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $industries = [
                ['IT & Software', 'Software development, infrastructure, cloud, cybersecurity and IT consulting roles.'],
                ['Technology', 'Emerging tech, SaaS, product management and engineering positions.'],
                ['Accounting & Finance', 'Financial analysis, accounting, audit, tax and banking professionals.'],
                ['Telecommunications', 'Network engineering, project management and telecom operations.'],
                ['Design & Multimedia', 'UX/UI design, graphic design, video production and creative roles.'],
                ['Human Resources', 'HR business partners, talent acquisition, L&D and compensation specialists.'],
                ['Healthcare', 'Clinical, pharmaceutical, health administration and medical technology.'],
                ['Construction & Engineering', 'Civil, mechanical, electrical engineering and project management.'],
                ['Retail & E-Commerce', 'Operations, merchandising, digital commerce and supply chain.'],
            ];
            @endphp

            @foreach($industries as [$title, $desc])
            <div class="bg-white border rounded-xl p-8 hover:shadow-md hover:border-indigo-200 transition">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900">{{ $title }}</h3>
                <p class="mt-3 text-gray-600">{{ $desc }}</p>
            </div>
            @endforeach
        </div>

        <div class="mt-16 bg-indigo-50 rounded-2xl p-10 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Don't See Your Industry?</h2>
            <p class="mt-3 text-gray-600 max-w-xl mx-auto">We work across many sectors. Get in touch and let us know how we can support your recruitment and business needs.</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Contact Us</a>
        </div>
    </div>
</section>
@endsection
