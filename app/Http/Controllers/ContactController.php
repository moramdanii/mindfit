<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Store contact message from public form
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Save to database
        $contact = Contact::create($validated);

        // Send email notification to admin
        try {
            Mail::send('emails.contact-notification', ['contact' => $contact], function ($message) use ($contact) {
                $message->to(env('MAIL_FROM_ADDRESS', 'admin@mindfit.com'))
                    ->subject('Pesan Baru dari ' . $contact->name);
            });
        } catch (\Exception $e) {
            Log::error('Failed to send contact notification email: ' . $e->getMessage());
        }

        return redirect('/#contact')->with('success', 'Pesan Anda telah dikirim. Terima kasih!');
    }
}
