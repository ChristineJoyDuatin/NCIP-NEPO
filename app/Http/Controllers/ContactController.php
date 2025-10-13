<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10'
        ]);

        try {
            Log::info('📧 CONTACT FORM RECEIVED:', $validated);

            $userEmail = $validated['email'];
            $userName = $validated['name'];

            // ✅ GAMITIN ANG USER'S EMAIL BILANG SENDER
            Mail::send([], [], function ($mailMessage) use ($validated, $userEmail, $userName) {
                $mailMessage->from($userEmail, $userName) // ⬅️ USER ANG MAGIGING SENDER
                          ->to('ninoemmanueltadeo@gmail.com') // ⬅️ ITO ANG TATANGGAP
                          ->subject('📧 Website Contact: ' . ($validated['subject'] ?: 'General Inquiry'))
                          ->html("
                              <h2>New Contact Form Submission</h2>
                              <p><strong>From:</strong> {$validated['name']} ({$validated['email']})</p>
                              <p><strong>Phone:</strong> " . ($validated['phone'] ?: 'Not provided') . "</p>
                              <p><strong>Subject:</strong> " . ($validated['subject'] ?: 'No subject') . "</p>
                              <p><strong>Message:</strong></p>
                              <div style='background: #f5f5f5; padding: 15px; border-radius: 5px;'>
                                  {$validated['message']}
                              </div>
                              <hr>
                              <p><small>Sent from NCIP Nueva Ecija website contact form</small></p>
                          ");
            });

            Log::info('✅ EMAIL SENT FROM USER TO YOUR EMAIL');

            return redirect()->route('contacts')
                ->with('success', '✅ Thank you for your message! We will get back to you soon.');

        } catch (\Exception $e) {
            Log::error('❌ Email sending failed: ' . $e->getMessage());
            
            return back()->with('error', '❌ Sorry, there was an error sending your message. Please try again later.');
        }
    }
}
