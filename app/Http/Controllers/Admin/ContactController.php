<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Display all contact messages
     */
    public function index()
    {
        $contacts = Contact::with('admin')->latest()->paginate(20);
        $unreadCount = Contact::unread()->count();

        return view('admin.contact.index', compact('contacts', 'unreadCount'));
    }

    /**
     * Show contact details
     */
    public function show($id)
    {
        $contact = Contact::with('admin')->findOrFail($id);

        // Mark as read if unread
        if ($contact->status === 'unread') {
            $contact->markAsRead();
        }

        return view('admin.contact.show', compact('contact'));
    }

    /**
     * Reply to contact message
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|max:5000',
        ]);

        $contact = Contact::findOrFail($id);

        // Mark as replied
        $contact->markAsReplied(Auth::id(), $request->reply);

        // Send email reply to user
        try {
            Mail::send('emails.contact-reply', [
                'contact' => $contact,
                'reply' => $request->reply
            ], function ($message) use ($contact) {
                $message->to($contact->email)
                    ->subject('Re: ' . $contact->subject);
            });

            return redirect()->route('admin.contact.show', $id)
                ->with('success', 'Balasan berhasil dikirim ke ' . $contact->email);
        } catch (\Exception $e) {
            return redirect()->route('admin.contact.show', $id)
                ->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /**
     * Delete contact message
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contact.index')
            ->with('success', 'Pesan berhasil dihapus');
    }
}
