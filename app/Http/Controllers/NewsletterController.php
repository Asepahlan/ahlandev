<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ], [
            'email.unique' => __('This email is already subscribed to our newsletter.'),
            'email.email' => __('Please enter a valid email address.'),
            'email.required' => __('Email is required.'),
        ]);

        Subscriber::create([
            'email' => $request->email,
            'is_active' => true,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Thank you! You have successfully subscribed to our newsletter.'),
            ]);
        }

        return back()->with('success', __('Thank you! You have successfully subscribed to our newsletter.'));
    }
}
