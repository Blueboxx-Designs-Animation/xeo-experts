@extends('layouts.app')
@section('title', 'Job Details')
@section('breadcrumbs') <span class="mx-2">/</span> <a href="{{ route('jobs') }}" class="hover:text-indigo-600">Jobs</a> <span class="mx-2">/</span> <span class="text-gray-700">Job Details</span> @endsection

@section('content')
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <div class="flex items-start justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Senior Software Engineer</h1>
                        <div class="mt-3 flex flex-wrap gap-3 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                XEO Experts
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                Dubai, UAE
                            </span>
                            <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded text-xs font-medium">Full-time</span>
                            <span class="inline-block px-2 py-0.5 bg-green-50 text-green-700 rounded text-xs font-medium">IT & Software</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 prose prose-gray max-w-none">
                    <h2>Job Description</h2>
                    <p>We are looking for an experienced Senior Software Engineer to join our client's growing engineering team. You will be responsible for designing, building and maintaining scalable software solutions.</p>

                    <h2>Requirements</h2>
                    <ul>
                        <li>5+ years of professional software development experience</li>
                        <li>Strong proficiency in one or more backend languages (PHP, Python, Java, Node.js)</li>
                        <li>Experience with modern frontend frameworks (React, Vue, Angular)</li>
                        <li>Solid understanding of database design and SQL</li>
                        <li>Experience with cloud platforms (AWS, GCP, Azure)</li>
                        <li>Excellent communication and collaboration skills</li>
                    </ul>

                    <h2>What We Offer</h2>
                    <ul>
                        <li>Competitive salary and benefits package</li>
                        <li>Professional development opportunities</li>
                        <li>Collaborative and supportive work environment</li>
                        <li>Opportunity to work on impactful projects</li>
                    </ul>
                </div>

                {{-- Application Form --}}
                <div class="mt-12 bg-gray-50 rounded-xl p-8" id="apply">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Apply for This Position</h2>
                    <form method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                <input type="text" name="name" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                <input type="email" name="email" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                <input type="tel" name="phone" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Resume / CV *</label>
                                <input type="file" name="resume" required accept=".pdf,.doc,.docx" class="w-full px-4 py-3 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cover Letter (optional)</label>
                            <input type="file" name="cover_letter" accept=".pdf,.doc,.docx" class="w-full px-4 py-3 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                            <textarea name="message" rows="4" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none" placeholder="Tell us about yourself..."></textarea>
                        </div>
                        <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Submit Application</button>
                    </form>
                </div>
            </div>

            <div>
                <div class="bg-gray-50 rounded-xl p-8 sticky top-24">
                    <h3 class="font-semibold text-gray-900 mb-4">Job Summary</h3>
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Category</dt>
                            <dd class="font-medium text-gray-900">IT & Software</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Location</dt>
                            <dd class="font-medium text-gray-900">Dubai, UAE</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Employment Type</dt>
                            <dd class="font-medium text-gray-900">Full-time</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Posted</dt>
                            <dd class="font-medium text-gray-900">{{ now()->format('d M Y') }}</dd>
                        </div>
                    </dl>

                    <a href="#apply" class="mt-6 w-full inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">Apply Now</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
