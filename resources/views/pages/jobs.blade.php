@extends('layouts.app')
@section('title', 'Jobs & Careers')
@section('meta_description', 'Browse open job listings at XEO Experts. Find opportunities in IT, Finance, Telecoms, HR and more.')
@section('breadcrumbs') <span class="mx-2">/</span> <span class="text-gray-700">Jobs</span> @endsection

@section('content')
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-gray-900">Jobs & Careers</h1>
        <p class="mt-4 text-lg text-gray-600">Explore current opportunities and find your next career move.</p>

        {{-- Search / Filter --}}
        <div class="mt-8 bg-gray-50 rounded-xl p-6 border">
            <form method="GET" action="{{ route('jobs') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Job title or keyword" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none bg-white">
                <input type="text" name="location" value="{{ request('location') }}" placeholder="Location" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none bg-white">
                <select name="category" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none bg-white text-gray-600">
                    <option value="">All Categories</option>
                    @foreach(['IT & Software', 'Technology', 'Accounting / Finance', 'Telecommunications', 'Design & Multimedia', 'Human Resource'] as $cat)
                    <option {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Search</button>
            </form>
        </div>

        {{-- Job Listings --}}
        <div class="mt-10 space-y-4">
            @php
            $sampleJobs = [
                ['Senior Software Engineer', 'IT & Software', 'Dubai, UAE', 'Full-time', 'senior-software-engineer'],
                ['Financial Analyst', 'Accounting / Finance', 'Abu Dhabi, UAE', 'Full-time', 'financial-analyst'],
                ['Network Engineer', 'Telecommunications', 'Dubai, UAE', 'Full-time', 'network-engineer'],
                ['UX/UI Designer', 'Design & Multimedia', 'Remote', 'Contract', 'ux-ui-designer'],
                ['HR Business Partner', 'Human Resource', 'Dubai, UAE', 'Full-time', 'hr-business-partner'],
                ['Customer Service Team Lead', 'Customer Service', 'Sharjah, UAE', 'Full-time', 'customer-service-team-lead'],
            ];
            @endphp

            @forelse($sampleJobs as [$title, $category, $location, $type, $slug])
            <a href="{{ route('jobs.details', $slug) }}" class="block bg-white border rounded-xl p-6 hover:shadow-md hover:border-indigo-200 transition">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                        <div class="mt-2 flex flex-wrap gap-3 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                {{ $category }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $location }}
                            </span>
                            <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded text-xs font-medium">{{ $type }}</span>
                        </div>
                    </div>
                    <span class="text-indigo-600 font-medium text-sm whitespace-nowrap">View Details &rarr;</span>
                </div>
            </a>
            @empty
            <div class="text-center py-16 text-gray-500">
                <p class="text-lg">No jobs found matching your criteria.</p>
                <p class="mt-2 text-sm">Try adjusting your search filters or check back later.</p>
            </div>
            @endforelse
        </div>

        {{-- Newsletter --}}
        <div class="mt-16 bg-indigo-50 rounded-2xl p-10 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Get Job Alerts</h2>
            <p class="mt-3 text-gray-600">Subscribe to receive notifications when new jobs matching your interests are posted.</p>
            <form class="mt-6 flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
                <input type="email" placeholder="Your email address" class="flex-1 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Subscribe</button>
            </form>
        </div>
    </div>
</section>
@endsection
