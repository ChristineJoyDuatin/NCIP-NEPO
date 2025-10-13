<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10'
        ]);

        try {
            // Log for debugging
            Log::info('📧 CONTACT FORM RECEIVED:', $validated);

            // Send simple email without Mail class
            Mail::send([], [], function ($message) use ($validated) {
                $message->to('ninoemmanueltadeo@gmail.com')
                        ->subject('📧 New Contact Form - NCIP Website')
                        ->html("
                            <h2>New Contact Form Submission</h2>
                            <p><strong>Name:</strong> {$validated['name']}</p>
                            <p><strong>Email:</strong> {$validated['email']}</p>
                            <p><strong>Phone:</strong> {$validated['phone'] ?? 'Not provided'}</p>
                            <p><strong>Subject:</strong> {$validated['subject'] ?? 'No subject'}</p>
                            <p><strong>Message:</strong> {$validated['message']}</p>
                            <hr>
                            <p><small>Sent from NCIP Nueva Ecija website</small></p>
                        ");
            });

            Log::info('✅ EMAIL SENT SUCCESSFULLY');

            return redirect()->route('contacts')
                ->with('success', '✅ Thank you for your message! We will get back to you soon.');

        } catch (\Exception $e) {
            Log::error('❌ Email sending failed: ' . $e->getMessage());
            
            return back()->with('error', '❌ Sorry, there was an error sending your message. Please try again later.');
        }
    }
}
