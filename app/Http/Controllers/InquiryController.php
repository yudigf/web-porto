<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $validated['ip_address'] = $request->ip();

        Inquiry::create($validated);

        return redirect()->back()->with('success', 'Your inquiry has been sent successfully.');
    }
}
