<?php

namespace Tests\Feature;

use App\Contribuable;
use App\Obligation;
use App\TrackedDocType;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkDeleteListsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_bulk_delete_contribuables(): void
    {
        $admin = $this->createUser('admin');
        $contribuables = collect(['Société A', 'Société B'])->map(function ($name) {
            return $this->createContribuable($name);
        });

        $this->actingAs($admin)
            ->postJson('/contribuables/bulk', ['ids' => $contribuables->pluck('id')->all()])
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 2]);

        foreach ($contribuables as $contribuable) {
            $this->assertDatabaseMissing('contribuables', ['id' => $contribuable->id]);
        }
    }

    public function test_bulk_user_deletion_cannot_include_the_current_admin(): void
    {
        $admin = $this->createUser('admin');
        $otherUser = $this->createUser('comptable');
        $anotherUser = $this->createUser('responsable_fiscal');

        $this->actingAs($admin)
            ->postJson('/users/bulk', ['ids' => [$admin->id, $otherUser->id]])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Votre propre compte ne peut pas être supprimé. Retirez-le de la sélection.']);

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        $this->assertDatabaseHas('users', ['id' => $otherUser->id]);

        $this->postJson('/users/bulk', ['ids' => [$otherUser->id, $anotherUser->id]])
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 2]);
        $this->assertDatabaseMissing('users', ['id' => $otherUser->id]);
        $this->assertDatabaseMissing('users', ['id' => $anotherUser->id]);
    }

    public function test_staff_can_bulk_delete_obligations(): void
    {
        $accountant = $this->createUser('comptable');
        $contribuable = $this->createContribuable('Société A');
        $type = TrackedDocType::create(['nom' => 'TVA', 'periodicite' => 'mensuelle']);
        $obligations = collect(['M01', 'M02'])->map(function ($period) use ($contribuable, $type) {
            return Obligation::create([
                'contribuable_id' => $contribuable->id,
                'tracked_doc_type_id' => $type->id,
                'annee' => 2026,
                'periode' => $period,
                'statut' => 'a_declarer',
            ]);
        });

        $this->actingAs($accountant)
            ->postJson('/obligations/bulk', ['ids' => $obligations->pluck('id')->all()])
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 2]);

        foreach ($obligations as $obligation) {
            $this->assertDatabaseMissing('obligations', ['id' => $obligation->id]);
        }
    }

    public function test_bulk_type_deletion_is_all_or_nothing_when_a_type_is_in_use(): void
    {
        $accountant = $this->createUser('comptable');
        $contribuable = $this->createContribuable('Société A');
        $usedType = TrackedDocType::create(['nom' => 'TVA', 'periodicite' => 'mensuelle']);
        $unusedType = TrackedDocType::create(['nom' => 'Déclaration libre', 'periodicite' => 'libre']);
        Obligation::create([
            'contribuable_id' => $contribuable->id,
            'tracked_doc_type_id' => $usedType->id,
            'annee' => 2026,
            'periode' => 'M01',
            'statut' => 'a_declarer',
        ]);

        $this->actingAs($accountant)
            ->postJson('/tracked-doc-types/bulk', ['ids' => [$usedType->id, $unusedType->id]])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Suppression impossible : des obligations sont rattachées aux types suivants : TVA.']);

        $this->assertDatabaseHas('tracked_doc_types', ['id' => $usedType->id]);
        $this->assertDatabaseHas('tracked_doc_types', ['id' => $unusedType->id]);

        $this->postJson('/tracked-doc-types/bulk', ['ids' => [$unusedType->id]])
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 1]);
        $this->assertDatabaseMissing('tracked_doc_types', ['id' => $unusedType->id]);
    }

    public function test_admin_sees_bulk_delete_on_all_individually_deletable_lists(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get('/contribuables')
            ->assertOk()
            ->assertSee('onclick="runContribuableBulkDelete()"', false);
        $this->get('/comptes')->assertOk()->assertSee('onclick="runUserBulkDelete()"', false);
        $this->get('/declarations')->assertOk()->assertSee('onclick="runObligationBulkDelete()"', false);
        $this->get('/declarations/types')->assertOk()->assertSee('onclick="runTrackedTypeBulkDelete()"', false);
    }

    public function test_accountant_keeps_only_the_bulk_delete_permissions_of_their_sections(): void
    {
        $accountant = $this->createUser('comptable');

        $this->actingAs($accountant)
            ->get('/contribuables')
            ->assertOk()
            ->assertDontSee('onclick="runContribuableBulkDelete()"', false);
        $this->get('/comptes')->assertForbidden();
        $this->get('/declarations')->assertOk()->assertSee('onclick="runObligationBulkDelete()"', false);
        $this->get('/declarations/types')->assertOk()->assertSee('onclick="runTrackedTypeBulkDelete()"', false);
    }

    private function createUser($role): User
    {
        return User::create([
            'name' => 'Test '.$role,
            'email' => $role.'-'.uniqid().'@example.test',
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => 'active',
        ]);
    }

    private function createContribuable($name): Contribuable
    {
        return Contribuable::create([
            'nom' => $name,
            'nom_raison_sociale' => $name,
        ]);
    }
}
