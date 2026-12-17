@extends('layouts.app')
@section('title', 'Our Services')
@section('meta_description', 'Explore XEO Experts recruitment, staffing and business support services.')
@section('breadcrumbs') <span class="mx-2">/</span> <span class="text-gray-700">Services</span> @endsection

@section('content')
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-14">
            <h1 class="text-4xl font-bold text-gray-900">Our Services</h1>
            <p class="mt-4 text-lg text-gray-600">XEO Experts offers a comprehensive range of recruitment and business support services designed to help you scale efficiently.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $services = [
                ['Full Cycle Recruitment', '360-degree recruitment from job brief through to candidate placement and onboarding support.', 'services.full-cycle-recruitment'],
                ['Candidate Sourcing', 'Proactive talent identification and outreach to build qualified candidate pipelines.', 'services.candidate-sourcing'],
                ['Candidate / Market Mapping', 'Strategic executive search, talent mapping and competitive market intelligence.', 'services.candidate-mapping'],
                ['Virtual Assistance', 'Dedicated virtual assistants for calendar management, research, data tasks and more.', 'services.virtual-assistance'],
                ['Customer Service', 'Outsourced voice and non-voice customer support to enhance your client experience.', 'services.customer-service'],
                ['Lead Generation', 'Targeted prospect research, data enrichment and qualified lead delivery.', 'services.lead-generation'],
                ['Administrative Support', 'Back-office data management, documentation and administrative task support.', 'services.administrative-support'],
                ['CV Formatting', 'Professional CV and resume formatting to present candidates at their best.', 'services.cv-formatting'],
                ['Payroll Solutions', 'Outsourced payroll processing, compliance and reporting.', 'services.payroll-solutions'],
            ];
            @endphp

            @foreach($services as [$title, $desc, $route])
            <a href="{{ route($route) }}" class="group block bg-white border rounded-xl p-8 hover:shadow-lg hover:border-indigo-200 transition">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 group-hover:text-indigo-600 transition">{{ $title }}</h3>
                <p class="mt-3 text-gray-600">{{ $desc }}</p>
                <span class="inline-block mt-4 text-sm font-medium text-indigo-600">Learn more &rarr;</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
