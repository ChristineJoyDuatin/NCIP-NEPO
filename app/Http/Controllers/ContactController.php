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

            // ✅ SOLUTION: Temporarily override mail config
            config([
                'mail.from.address' => $validated['email'],
                'mail.from.name' => $validated['name']
            ]);

            // Now send email - it will use user's email as sender
            Mail::send([], [], function ($mailMessage) use ($validated) {
                $mailMessage->to('ninoemmanueltadeo@gmail.com')
                          ->subject('📧 Website Contact: ' . ($validated['subject'] ?: 'General Inquiry'))
                          ->html("
                              <h2>New Contact Form Submission</h2>
                              <p><strong>From:</strong> {$validated['name']} ({$validated['email']})</p>
                              <p><strong>Phone:</strong> " . ($validated['phone'] ?: 'Not provided') . "</p>
                              <p><strong>Subject:</strong> " . ($validated['subject'] ?: 'No subject') . "</p>
                              <p><strong>Message:</strong><br>{$validated['message']}</p>
                              <hr>
                              <p><small>Sent from NCIP Nueva Ecija website</small></p>
                          ");
            });

            // ✅ Reset to default config
            config([
                'mail.from.address' => env('MAIL_FROM_ADDRESS', 'noreply@ncip-nuevaecija.site'),
                'mail.from.name' => env('MAIL_FROM_NAME', 'NCIP Nueva Ecija')
            ]);

            return redirect()->route('contacts')
                ->with('success', '✅ Thank you for your message! We will respond soon.');

        } catch (\Exception $e) {
            Log::error('❌ Email error: ' . $e->getMessage());
            return back()->with('error', '❌ System error. Please try again.');
        }
    }
}
