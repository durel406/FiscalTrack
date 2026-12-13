<?php

namespace Tests\Feature;

use App\EmailDelivery;
use App\Mail\AlerteContribuableMail;
use App\Services\MailDeliveryService;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_identical_delivery_events_are_sent_only_once(): void
    {
        Mail::fake();

        $user = User::create([
            'name' => 'Contribuable test',
            'email' => 'contribuable@example.test',
            'password' => Hash::make('temporary-password'),
            'role' => 'contribuable',
            'status' => 'active',
        ]);
        $service = app(MailDeliveryService::class);

        $this->assertTrue($service->send($user, 'test', 'Titre', 'Message', '/', 'dedupe:test'));
        $this->assertTrue($service->send($user, 'test', 'Titre', 'Message', '/', 'dedupe:test'));

        Mail::assertSent(AlerteContribuableMail::class);
        $this->assertSame(1, (int) EmailDelivery::where('event_key', 'dedupe:test')->value('attempt_count'));
        $this->assertDatabaseHas('email_deliveries', [
            'event_key' => 'dedupe:test',
            'status' => 'sent',
        ]);
    }

    public function test_password_reset_request_page_is_available(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('/password/email')
            ->assertSee('name="email"', false)
            ->assertSee('class="password-page-return"', false)
            ->assertSee('Retour à la connexion')
            ->assertSee('href="' . route('login') . '"', false);
    }
}
