@extends('layouts.app')
@section('title', 'Candidate / Market Mapping')
@section('meta_description', 'XEO Experts Candidate / Market Mapping - Our mapping service provides structured intelligence on talent pools, competitor organisations and market dynamics — enabling data-driven hiring and strategic workforce planning.')
@section('breadcrumbs') <span class="mx-2">/</span> <a href="{{ route('services') }}" class="hover:text-indigo-600">Services</a> <span class="mx-2">/</span> <span class="text-gray-700">Candidate / Market Mapping</span> @endsection

@section('content')
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h1 class="text-4xl font-bold text-gray-900">Candidate / Market Mapping</h1>
                <p class="mt-6 text-lg text-gray-600 leading-relaxed">Our mapping service provides structured intelligence on talent pools, competitor organisations and market dynamics — enabling data-driven hiring and strategic workforce planning.</p>

                <div class="mt-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">What We Offer</h2>
                    <div class="space-y-4">
                        <div class="flex gap-3"><svg class="w-5 h-5 text-indigo-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><p class="text-gray-600">Executive search and leadership mapping</p></div>
<div class="flex gap-3"><svg class="w-5 h-5 text-indigo-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><p class="text-gray-600">Competitor talent pool analysis</p></div>
<div class="flex gap-3"><svg class="w-5 h-5 text-indigo-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><p class="text-gray-600">Market compensation benchmarking</p></div>
<div class="flex gap-3"><svg class="w-5 h-5 text-indigo-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><p class="text-gray-600">Organisation charting and reporting structure mapping</p></div>
<div class="flex gap-3"><svg class="w-5 h-5 text-indigo-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><p class="text-gray-600">Strategic workforce planning insights</p></div>
                    </div>
                </div>

                <div class="mt-10">
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Get Started</a>
                </div>
            </div>

            <div>
                <div class="bg-gray-50 rounded-xl p-8 sticky top-24">
                    <h3 class="font-semibold text-gray-900 mb-4">All Services</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('services.full-cycle-recruitment') }}" class="text-gray-600 hover:text-indigo-600">Full Cycle Recruitment</a></li>
                        <li><a href="{{ route('services.candidate-sourcing') }}" class="text-gray-600 hover:text-indigo-600">Candidate Sourcing</a></li>
                        <li><a href="{{ route('services.candidate-mapping') }}" class="text-gray-600 hover:text-indigo-600">Candidate / Market Mapping</a></li>
                        <li><a href="{{ route('services.virtual-assistance') }}" class="text-gray-600 hover:text-indigo-600">Virtual Assistance</a></li>
                        <li><a href="{{ route('services.customer-service') }}" class="text-gray-600 hover:text-indigo-600">Customer Service</a></li>
                        <li><a href="{{ route('services.lead-generation') }}" class="text-gray-600 hover:text-indigo-600">Lead Generation</a></li>
                        <li><a href="{{ route('services.administrative-support') }}" class="text-gray-600 hover:text-indigo-600">Administrative Support</a></li>
                        <li><a href="{{ route('services.cv-formatting') }}" class="text-gray-600 hover:text-indigo-600">CV Formatting</a></li>
                        <li><a href="{{ route('services.payroll-solutions') }}" class="text-gray-600 hover:text-indigo-600">Payroll Solutions</a></li>
                    </ul>

                    <div class="mt-8 p-6 bg-indigo-700 rounded-lg text-white">
                        <h4 class="font-semibold">Need Help?</h4>
                        <p class="mt-2 text-sm text-indigo-100">Contact us to discuss your requirements.</p>
                        <a href="{{ route('contact') }}" class="mt-3 inline-block text-sm font-medium underline">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
