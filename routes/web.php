<?php

use App\Models\Profile;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ReasonController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\FaqController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $profile = Profile::first();
    $services = Service::all();
    $sliders = Slider::all();
    $reasons = \App\Models\Reason::all();
    $faqs = \App\Models\Faq::all();
    $testimonials = Testimonial::orderBy('created_at', 'asc')->take(5)->get();
    return view('company', compact('profile', 'services', 'sliders', 'reasons', 'faqs', 'testimonials'));
});

// Frontend services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');

// Admin panel
Route::prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('profile', ProfileController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('reasons', ReasonController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('faqs', FaqController::class);
});

Route::post('/faq-question', [FaqController::class, 'storeQuestion'])->name('faq.storeQuestion');
Route::post('/testimonials/store-cs', [TestimonialController::class, 'storeFromCS'])->name('testimonials.storeFromCS');
