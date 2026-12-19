<?php

namespace Tests\Feature;

use App\Contribuable;
use App\Document;
use App\Obligation;
use App\TrackedDocType;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ArchivesCorbeilleTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_deletable_entities_appear_in_archives_corbeille_and_can_be_restored(): void
    {
        $admin = $this->createUser('admin');
        $contrib = Contribuable::create([
            'nom' => 'SARL Corbeille',
            'nom_raison_sociale' => 'SARL Corbeille',
            'niu' => 'M0101010101C',
            'email' => 'corbeille@example.test',
        ]);
        $typeUsed = TrackedDocType::create(['nom' => 'TVA', 'periodicite' => 'mensuelle', 'organisme_defaut' => 'DGI']);
        $typeUnused = TrackedDocType::create(['nom' => 'Patente Test', 'periodicite' => 'annuelle', 'organisme_defaut' => 'DGI']);
        $obligation = Obligation::create([
            'contribuable_id' => $contrib->id,
            'tracked_doc_type_id' => $typeUsed->id,
            'annee' => 2026,
            'periode' => 'M06',
            'statut' => Obligation::STATUT_A_DECLARER,
            'organisme' => 'DGI',
        ]);
        $document = Document::create([
            'nom' => 'Quittance Juin',
            'type' => 'Quittance',
            'contribuable_id' => $contrib->id,
            'obligation_id' => $obligation->id,
        ]);
        $otherUser = $this->createUser('comptable');

        $this->actingAs($admin);

        // Déplacement dans la corbeille
        $this->patchJson('/documents/'.$document->id.'/archive')->assertOk();
        $this->deleteJson('/obligations/'.$obligation->id)->assertOk();
        $this->deleteJson('/tracked-doc-types/'.$typeUnused->id)->assertOk();
        $this->deleteJson('/users/'.$otherUser->id)->assertOk();
        $this->deleteJson('/contribuables/'.$contrib->id)->assertOk();

        // Vérification dans /archives/items
        $itemsRes = $this->getJson(route('archives.items'))->assertOk();
        $typesInTrash = collect($itemsRes->json('items'))->pluck('type')->unique()->sort()->values()->all();
        $this->assertSame(['contribuable', 'document', 'obligation', 'tracked_doc_type', 'user'], $typesInTrash);

        // Page /archives contient la corbeille et les actions admin
        $this->get(route('archives.index'))
            ->assertOk()
            ->assertSee('Archives (Corbeille)')
            ->assertSee('Vider la corbeille')
            ->assertSee('SARL Corbeille')
            ->assertSee('Quittance Juin')
            ->assertSee('Patente Test');

        // Un utilisateur en corbeille ne peut plus se connecter
        $this->assertSoftDeleted('users', ['id' => $otherUser->id]);
        $this->assertNull(User::find($otherUser->id));

        // Restauration en masse (respecte l'ordre parent -> enfant)
        $this->postJson(route('archives.bulk'), [
            'action' => 'restore',
            'items' => [
                ['type' => 'obligation', 'id' => $obligation->id],
                ['type' => 'document', 'id' => $document->id],
                ['type' => 'contribuable', 'id' => $contrib->id],
                ['type' => 'tracked_doc_type', 'id' => $typeUnused->id],
                ['type' => 'user', 'id' => $otherUser->id],
            ],
        ])
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 5]);

        $this->assertNotNull(Contribuable::find($contrib->id));
        $this->assertNotNull(Obligation::find($obligation->id));
        $this->assertNotNull(TrackedDocType::find($typeUnused->id));
        $this->assertNotNull(User::find($otherUser->id));
        $this->assertNull(Document::find($document->id)->archived_at);
    }

    public function test_role_visibility_and_permanent_delete_permissions_in_corbeille(): void
    {
        $admin = $this->createUser('admin');
        $comptable = $this->createUser('comptable');
        $fiscal = $this->createUser('responsable_fiscal');

        $contrib = Contribuable::create(['nom' => 'Client B', 'nom_raison_sociale' => 'Client B']);
        $type = TrackedDocType::create(['nom' => 'IGS', 'periodicite' => 'trimestrielle']);
        $obligation = Obligation::create([
            'contribuable_id' => $contrib->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'T2',
            'statut' => Obligation::STATUT_A_DECLARER,
        ]);
        $doc = Document::create(['nom' => 'Piece Archivee', 'archived_at' => now()]);
        $trashedUser = $this->createUser('comptable');

        $obligation->delete();
        $trashedUser->delete();
        $contrib->delete();

        // Le responsable fiscal voit obligations & types, pas documents/contribuables/users
        $fiscalItems = $this->actingAs($fiscal)
            ->getJson(route('archives.items'))
            ->assertOk()
            ->json('items');
        $this->assertSame(['obligation'], collect($fiscalItems)->pluck('type')->all());

        // Le comptable voit documents, obligations & types, pas contribuables/users
        $comptableItems = $this->actingAs($comptable)
            ->getJson(route('archives.items'))
            ->assertOk()
            ->json('items');
        $this->assertSame(['document', 'obligation'], collect($comptableItems)->pluck('type')->sort()->values()->all());

        // Non-admin ne peut pas supprimer définitivement ni vider la corbeille
        $this->actingAs($comptable)
            ->deleteJson('/archives/obligation/'.$obligation->id)
            ->assertForbidden();
        $this->actingAs($fiscal)
            ->postJson(route('archives.bulk'), [
                'action' => 'delete',
                'items' => [['type' => 'obligation', 'id' => $obligation->id]],
            ])
            ->assertForbidden();
        $this->actingAs($comptable)
            ->postJson(route('archives.empty'))
            ->assertForbidden();

        // Admin peut vider la corbeille définitivement
        $this->actingAs($admin)
            ->postJson(route('archives.empty'))
            ->assertOk()
            ->assertJson(['success' => true, 'items' => []]);

        $this->assertDatabaseMissing('documents', ['id' => $doc->id]);
        $this->assertDatabaseMissing('obligations', ['id' => $obligation->id]);
        $this->assertDatabaseMissing('contribuables', ['id' => $contrib->id]);
        $this->assertDatabaseMissing('users', ['id' => $trashedUser->id]);
    }

    public function test_cannot_restore_obligation_while_its_contribuable_is_in_corbeille(): void
    {
        $admin = $this->createUser('admin');
        $contrib = Contribuable::create(['nom' => 'Client C', 'nom_raison_sociale' => 'Client C']);
        $type = TrackedDocType::create(['nom' => 'CNPS', 'periodicite' => 'mensuelle']);
        $obligation = Obligation::create([
            'contribuable_id' => $contrib->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'M03',
            'statut' => Obligation::STATUT_A_DECLARER,
        ]);

        $obligation->delete();
        $contrib->delete();

        $this->actingAs($admin)
            ->patchJson('/archives/obligation/'.$obligation->id.'/restore')
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Restaurez d’abord le contribuable associé avant de restaurer cette obligation.']);

        $this->patchJson('/archives/contribuable/'.$contrib->id.'/restore')->assertOk();
        $this->patchJson('/archives/obligation/'.$obligation->id.'/restore')->assertOk();
        $this->assertNotNull(Obligation::find($obligation->id));
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'Test '.$role,
            'email' => $role.'-'.uniqid().'@example.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status' => 'active',
        ]);
    }
}
