<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetMailFailureTest extends TestCase
{
    public function test_mail_transport_failure_returns_an_actionable_form_error(): void
    {
        Password::shouldReceive('sendResetLink')
            ->once()
            ->with(['email' => 'person@example.test'])
            ->andThrow(new \Swift_TransportException('SMTP host could not be resolved.'));

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'person@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors([
                'email' => 'Le courriel de réinitialisation n’a pas pu être envoyé. Vérifiez la connexion Internet et les paramètres SMTP, puis réessayez.',
            ]);
    }
}
