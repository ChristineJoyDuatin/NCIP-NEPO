<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            // For testing - log the data first
            Log::info('✅ CONTACT FORM SUBMITTED:', [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? 'No phone',
                'subject' => $validated['subject'] ?? 'No subject',
                'message' => $validated['message']
            ]);

            // Success message - redirect back to contact page
            return redirect()->route('contacts')
                ->with('success', '✅ Thank you for your message! We will get back to you soon.');

        } catch (\Exception $e) {
            Log::error('❌ Contact form error: ' . $e->getMessage());
            
            return back()->with('error', '❌ Sorry, there was an error sending your message. Please try again later.');
        }
    }
}
