<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'services' => Service::featured()->orderBy('sort_order')->limit(3)->get(),
            'projects' => Project::featured()->orderBy('sort_order')->limit(4)->get(),
            'testimonials' => Testimonial::featured()->with('project')->limit(4)->get(),
        ]);
    }
}
