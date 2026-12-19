<?php

namespace Tests\Feature;

use App\Contribuable;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MobileResponsiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_auth_screens_include_mobile_viewport_and_breakpoints(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false)
            ->assertSee('position:static;display:inline-block;margin-top:26px', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false)
            ->assertSee('@media (max-width: 480px)', false);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('@media (max-width:480px)', false);
    }

    public function test_authenticated_layout_routes_include_mobile_drawer_backdrop_and_responsive_rules(): void
    {
        $admin = $this->createUser('admin');

        $routes = [
            'dashboard',
            'contribuables.index',
            'declarations.index',
            'declarations.types',
            'documents.index',
            'archives.index',
            'comptes.index',
            'notifications.index',
            'profile.index',
            'settings.index',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false)
                ->assertSee('id="menuToggle"', false)
                ->assertSee('id="sidebarBackdrop"', false)
                ->assertSee('@media (max-width:760px)', false)
                ->assertSee('@media (max-width:520px)', false)
                ->assertSee('@media (max-width:420px)', false)
                ->assertSee('.sticky-col{position:static;box-shadow:none;}', false)
                ->assertSee('.modal-foot{display:flex;flex:0 0 auto;justify-content:center;', false)
                ->assertDontSee('style="justify-content:space-between;flex-wrap:wrap;gap:8px;"', false);
        }

        $this->actingAs($admin)
            ->get(route('accueil'))
            ->assertOk()
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false)
            ->assertSee('id="sidebarBackdrop"', false);
    }

    public function test_contribuable_portal_renders_mobile_responsive_layout(): void
    {
        $contribuable = Contribuable::create([
            'nom' => 'SARL Mobile',
            'nom_raison_sociale' => 'SARL Mobile',
        ]);

        $user = User::create([
            'name' => 'SARL Mobile',
            'email' => 'mobile-portal@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuable->id,
        ]);

        $this->actingAs($user)
            ->get(route('contribuable.portal'))
            ->assertOk()
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false)
            ->assertSee('@media (max-width: 720px)', false)
            ->assertSee('@media (max-width: 440px)', false);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'User ' . ucfirst($role),
            'email' => $role . '-' . uniqid() . '@example.test',
            'password' => Hash::make('Password123!'),
            'role' => $role,
            'status' => 'active',
        ]);
    }
}
