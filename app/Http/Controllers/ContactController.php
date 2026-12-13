<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Handle the contact form submission
    public function submit(Request $request): RedirectResponse
    {

     // Check if the form inputs are valid
        $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        // Return to the contact page with the demonstration disclosure.
        return redirect()
            ->route('contact.show')
            ->with('contact_demo_disclosure', true);
    }
}
