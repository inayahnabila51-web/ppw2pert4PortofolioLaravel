<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ContactAdminController extends Controller
{
    public function index()
    {
        return view('contacts.index', [
            'contacts'    => Contact::latest()->paginate(10),
            'unreadCount' => Contact::where('is_read', false)->count(),
        ]);
    }

    public function show(Contact $contact)
    {
        // buka pesan = tandai sudah dibaca
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('contacts.show', compact('contact'));
    }
}