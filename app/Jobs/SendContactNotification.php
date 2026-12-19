<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public Contact $contact)
    {
    }

    public function handle(): void
    {

        $adminEmail = User::where('role', 'admin')->value('email') ?? 'admin@example.com';

        Mail::raw(
            "Pesan baru dari {$this->contact->name} ({$this->contact->email})\n\n".
            "Subjek: ".($this->contact->subject ?: '-')."\n\n".
            $this->contact->message,
            fn ($m) => $m->to($adminEmail)->subject('Pesan kontak baru: '.($this->contact->subject ?: 'Tanpa subjek'))
        );

        Log::info('Notifikasi kontak terkirim', ['contact_id' => $this->contact->id]);
    }
}