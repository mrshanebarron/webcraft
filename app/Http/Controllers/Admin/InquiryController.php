<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index()
    {
        return view('admin.inquiries.index', [
            'inquiries' => Inquiry::with('service')->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $inquiry->update($request->only('status'));
        return back()->with('success', 'Status updated.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();
        return back()->with('success', 'Inquiry deleted.');
    }
}
