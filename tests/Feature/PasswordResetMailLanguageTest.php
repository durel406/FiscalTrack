<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;

class PasswordResetMailLanguageTest extends TestCase
{
    public function test_password_reset_notification_is_in_french(): void
    {
        $this->assertSame('fr', $this->app->getLocale());

        $user = new User();
        $user->email = 'person@example.test';

        $mail = (new ResetPassword('test-token'))->toMail($user);

        $this->assertSame('Réinitialisation du mot de passe', $mail->subject);
        $this->assertSame('Réinitialiser mon mot de passe', $mail->actionText);
        $this->assertContains(
            'Vous recevez cet e-mail parce qu’une demande de réinitialisation du mot de passe a été effectuée pour votre compte.',
            $mail->introLines
        );
        $this->assertContains(
            'Ce lien de réinitialisation expirera dans 60 minutes.',
            $mail->outroLines
        );
        $this->assertContains(
            'Si vous n’êtes pas à l’origine de cette demande, vous pouvez ignorer ce message.',
            $mail->outroLines
        );

        $html = $mail->render();

        $this->assertStringContainsString('Bonjour !', $html);
        $this->assertStringContainsString('Cordialement', $html);
        $this->assertStringContainsString('Tous droits réservés.', $html);
        $this->assertStringContainsString('copiez et collez l’URL ci-dessous', $html);
        $this->assertStringNotContainsString('Hello!', $html);
        $this->assertStringNotContainsString('If you’re having trouble clicking', $html);
    }
}
