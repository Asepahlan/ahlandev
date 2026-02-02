<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewContactMessage;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create($validated);

        // Send Notification Email
        // User requesting to disable email for now
        /*
        try {
            Mail::to('admin@example.com')->send(new NewContactMessage($validated));
        } catch (\Exception $e) {
            // Log error
        }
        */

        return back()->with('success', __('Your message has been sent. We will get back to you shortly!'));
    }
}
