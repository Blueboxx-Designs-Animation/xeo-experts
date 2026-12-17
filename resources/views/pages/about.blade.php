@extends('layouts.app')
@section('title', 'About XEO Experts')
@section('meta_description', 'Learn about XEO Experts — our mission, values and what sets us apart in recruitment and business support.')
@section('breadcrumbs') <span class="mx-2">/</span> <span class="text-gray-700">About</span> @endsection

@section('content')
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl font-bold text-gray-900">About XEO Experts</h1>
            <p class="mt-6 text-lg text-gray-600 leading-relaxed">XEO Experts is a recruitment, staffing and business support services provider dedicated to connecting businesses with exceptional talent and providing operational solutions that drive growth.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-12 mt-16">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Our Mission</h2>
                <p class="mt-4 text-gray-600 leading-relaxed">To empower organisations with the right people and the right support, enabling them to achieve their strategic objectives efficiently and sustainably.</p>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Our Vision</h2>
                <p class="mt-4 text-gray-600 leading-relaxed">To be a trusted global partner for businesses seeking premium recruitment, staffing and business support solutions across diverse industries.</p>
            </div>
        </div>

        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">What Sets Us Apart</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['Industry Knowledge', 'Deep expertise across IT, Finance, Telecoms, HR and more.'],
                    ['Tailored Approach', 'Customised solutions for each client and requirement.'],
                    ['Quality First', 'Rigorous vetting and screening for every candidate.'],
                    ['End-to-End Service', 'Complete lifecycle support from sourcing to onboarding.'],
                ] as [$t, $d])
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="font-semibold text-gray-900">{{ $t }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $d }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
