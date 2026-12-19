<?php

namespace Tests\Feature;

use App\Contribuable;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RealtimeLoadingFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_pages_include_realtime_loading_bar_badge_and_button_spinner_hook(): void
    {
        $admin = User::create([
            'name' => 'Admin Loader',
            'email' => 'admin-loader@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        foreach (['dashboard', 'contribuables.index', 'declarations.index', 'documents.index', 'archives.index', 'profile.index'] as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('id="appLoadingBar"', false)
                ->assertSee('id="appLoadingBadge"', false)
                ->assertSee('id="appLoadingBadgeText"', false)
                ->assertSee('initRealtimeLoadingFeedback', false)
                ->assertSee('.btn.is-loading::before', false);
        }

        $this->actingAs($admin)
            ->get(route('accueil'))
            ->assertOk()
            ->assertSee('id="appLoadingBar"', false)
            ->assertSee('id="appLoadingBadge"', false);
    }

    public function test_login_password_reset_and_contribuable_portal_include_loading_feedback(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Connexion en cours…', false)
            ->assertSee('.btn-submit.is-loading::before', false);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Envoi en cours…', false);

        $contribuable = Contribuable::create([
            'nom' => 'SARL Loader',
            'nom_raison_sociale' => 'SARL Loader',
        ]);

        $user = User::create([
            'name' => 'SARL Loader',
            'email' => 'portal-loader@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuable->id,
        ]);

        $this->actingAs($user)
            ->get(route('contribuable.portal'))
            ->assertOk()
            ->assertSee('id="appLoadingBar"', false)
            ->assertSee('id="appLoadingBadge"', false)
            ->assertSee('Mise à jour en cours…', false);
    }
}
