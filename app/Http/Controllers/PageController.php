<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function fullCycleRecruitment()
    {
        return view('pages.services.full-cycle-recruitment');
    }

    public function candidateSourcing()
    {
        return view('pages.services.candidate-sourcing');
    }

    public function candidateMapping()
    {
        return view('pages.services.candidate-mapping');
    }

    public function virtualAssistance()
    {
        return view('pages.services.virtual-assistance');
    }

    public function customerService()
    {
        return view('pages.services.customer-service');
    }

    public function leadGeneration()
    {
        return view('pages.services.lead-generation');
    }

    public function administrativeSupport()
    {
        return view('pages.services.administrative-support');
    }

    public function cvFormatting()
    {
        return view('pages.services.cv-formatting');
    }

    public function payrollSolutions()
    {
        return view('pages.services.payroll-solutions');
    }

    public function industries()
    {
        return view('pages.industries');
    }

    public function jobs()
    {
        return view('pages.jobs');
    }

    public function jobDetails($slug)
    {
        return view('pages.job-details', compact('slug'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        return back()->with('success', 'Thank you for your enquiry. We will get back to you shortly.');
    }
}
