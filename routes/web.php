<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/full-cycle-recruitment', [PageController::class, 'fullCycleRecruitment'])->name('services.full-cycle-recruitment');
Route::get('/services/candidate-sourcing', [PageController::class, 'candidateSourcing'])->name('services.candidate-sourcing');
Route::get('/services/candidate-mapping', [PageController::class, 'candidateMapping'])->name('services.candidate-mapping');
Route::get('/services/virtual-assistance', [PageController::class, 'virtualAssistance'])->name('services.virtual-assistance');
Route::get('/services/customer-service', [PageController::class, 'customerService'])->name('services.customer-service');
Route::get('/services/lead-generation', [PageController::class, 'leadGeneration'])->name('services.lead-generation');
Route::get('/services/administrative-support', [PageController::class, 'administrativeSupport'])->name('services.administrative-support');
Route::get('/services/cv-formatting', [PageController::class, 'cvFormatting'])->name('services.cv-formatting');
Route::get('/services/payroll-solutions', [PageController::class, 'payrollSolutions'])->name('services.payroll-solutions');
Route::get('/industries', [PageController::class, 'industries'])->name('industries');
Route::get('/jobs', [PageController::class, 'jobs'])->name('jobs');
Route::get('/jobs/{slug}', [PageController::class, 'jobDetails'])->name('jobs.details');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
