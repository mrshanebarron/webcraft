<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|max:50',
            'company' => 'nullable|max:255',
            'service_id' => 'nullable|exists:services,id',
            'budget_range' => 'nullable|max:100',
            'message' => 'required|max:5000',
        ]);

        Inquiry::create($validated);

        return back()->with('success', 'Thanks for reaching out! We\'ll get back to you within 24 hours.');
    }
}
