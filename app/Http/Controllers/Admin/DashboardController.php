<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProjects' => Project::count(),
            'totalInquiries' => Inquiry::count(),
            'newInquiries' => Inquiry::new()->count(),
            'recentInquiries' => Inquiry::with('service')->latest()->limit(5)->get(),
        ]);
    }
}
