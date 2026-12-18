<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private array $data = [
        'name'    => 'Budi',
        'email'   => 'budi@example.com',
        'subject' => 'Halo',
        'message' => 'Ini pesan percobaan yang cukup panjang.',
    ];

    public function test_pesan_valid_tersimpan_dan_job_masuk_antrean(): void
    {
        Queue::fake();

        $this->post('/contact', $this->data)->assertRedirect();

        $this->assertDatabaseHas('contacts', ['email' => 'budi@example.com']);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_pesan_tidak_valid_ditolak(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'bukan-email', 'message' => 'pendek'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertSame(0, Contact::count());
    }

    public function test_kirim_ke_4_kali_kena_rate_limit_429(): void
    {
        Queue::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $this->data)->assertRedirect();
        }

        $this->post('/contact', $this->data)->assertStatus(429);
    }
}