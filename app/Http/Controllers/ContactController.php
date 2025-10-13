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
            Log::info('📧 CONTACT FORM RECEIVED:', $validated);

            $name = $validated['name'];
            $userEmail = $validated['email']; // User's email from form
            $phone = $validated['phone'] ?: 'Not provided';
            $subject = $validated['subject'] ?: 'General Inquiry';

            // ✅ FIX: Use user's email as the FROM address
            Mail::send([], [], function ($mailMessage) use ($name, $userEmail, $phone, $subject, $validated) {
                $mailMessage->from($userEmail, $name) // ⬅️ USER'S EMAIL AS SENDER
                          ->to('ninoemmanueltadeo@gmail.com') // ⬅️ YOUR EMAIL AS RECIPIENT
                          ->subject('📧 Website Contact: ' . $subject)
                          ->html("
                              <h2>New Contact Form Submission</h2>
                              <p><strong>From:</strong> {$name} ({$userEmail})</p>
                              <p><strong>Phone:</strong> {$phone}</p>
                              <p><strong>Subject:</strong> {$subject}</p>
                              <p><strong>Message:</strong></p>
                              <div style='background: #f5f5f5; padding: 15px; border-radius: 5px;'>
                                  {$validated['message']}
                              </div>
                              <hr>
                              <p><small>Sent from NCIP Nueva Ecija website contact form</small></p>
                          ");
            });

            Log::info('✅ EMAIL SENT FROM USER TO OFFICE');

            return redirect()->route('contacts')
                ->with('success', '✅ Thank you for your message! We will get back to you soon.');

        } catch (\Exception $e) {
            Log::error('❌ Email sending failed: ' . $e->getMessage());
            
            return back()->with('error', '❌ Sorry, there was an error sending your message. Please try again later.');
        }
    }
}
