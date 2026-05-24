<?php

namespace App\Http\Controllers;

use App\Models\PartnerApplication;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        return view('partner.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company'      => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:30',
            'sector'       => 'nullable|string|max:100',
            'message'      => 'nullable|string',
        ]);

        PartnerApplication::create($validated);

        return back()->with('success', 'Votre candidature a été reçue. Notre équipe vous contactera sous 48h.');
    }
}
