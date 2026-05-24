<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Could dispatch a mail/notification job here
        // Mail::to('contact@hagroup.ma')->send(new ContactMail($validated));

        return back()->with('success', 'Votre message a été envoyé. Nous vous répondrons sous 24h.');
    }
}
