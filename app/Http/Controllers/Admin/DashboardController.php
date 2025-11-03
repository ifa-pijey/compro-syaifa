<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\Faq;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'sliders' => Slider::count(),
            'testimonials' => Testimonial::count(),
            'faqs' => Faq::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
