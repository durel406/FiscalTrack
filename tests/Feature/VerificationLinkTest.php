<?php

namespace Tests\Feature;

use App\Contribuable;
use App\Obligation;
use App\TrackedDocType;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VerificationLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_declarations_page_renders_verification_link_actions_and_modal(): void
    {
        $user = $this->createUser('comptable');
        $contribuable = Contribuable::create([
            'nom' => 'SARL Verification',
            'nom_raison_sociale' => 'SARL Verification',
            'lien_verification' => 'https://www.impots.cm/dossier/123',
        ]);
        $type = TrackedDocType::create(['nom' => 'TVA', 'periodicite' => 'mensuelle']);
        Obligation::create([
            'contribuable_id' => $contribuable->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'M05',
            'statut' => Obligation::STATUT_A_DECLARER,
        ]);

        $this->actingAs($user)
            ->get(route('declarations.index'))
            ->assertOk()
            ->assertSee('id="ov-modalVerifLink"', false)
            ->assertSee('onclick="submitVerifLink()"', false)
            ->assertSee('editVerifLink(', false)
            ->assertSee('openVerifLink(', false)
            ->assertSee('Enregistrer le lien de vérification', false)
            ->assertSee('Ouvrir le lien de vérification', false)
            ->assertSee('Modifier le lien de vérification', false)
            ->assertSee('contribuable_lien_verification', false)
            ->assertSee('https:\/\/www.impots.cm\/dossier\/123', false);
    }

    public function test_staff_can_save_update_and_clear_taxpayer_verification_link(): void
    {
        $user = $this->createUser('responsable_fiscal');
        $contribuable = Contribuable::create([
            'nom' => 'Entreprise Horizon',
            'nom_raison_sociale' => 'Entreprise Horizon',
        ]);
        $type = TrackedDocType::create(['nom' => 'IGS', 'periodicite' => 'trimestrielle']);
        Obligation::create([
            'contribuable_id' => $contribuable->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'T1',
            'statut' => Obligation::STATUT_A_DECLARER,
        ]);

        $this->actingAs($user)
            ->patchJson('/contribuables/'.$contribuable->id.'/lien-verification', [
                'lien_verification' => 'https://www.impots.cm/verif/horizon',
            ])
            ->assertOk()
            ->assertJsonPath('contribuable.lien_verification', 'https://www.impots.cm/verif/horizon');

        $this->assertDatabaseHas('contribuables', [
            'id' => $contribuable->id,
            'lien_verification' => 'https://www.impots.cm/verif/horizon',
        ]);

        $this->getJson('/obligations')
            ->assertOk()
            ->assertJsonPath('obligations.0.contribuable_lien_verification', 'https://www.impots.cm/verif/horizon');

        $this->patchJson('/contribuables/'.$contribuable->id.'/lien-verification', [
            'lien_verification' => 'https://www.cnps.cm/verif/horizon',
        ])
            ->assertOk()
            ->assertJsonPath('contribuable.lien_verification', 'https://www.cnps.cm/verif/horizon');

        $this->patchJson('/contribuables/'.$contribuable->id.'/lien-verification', [
            'lien_verification' => null,
        ])
            ->assertOk()
            ->assertJsonPath('contribuable.lien_verification', null);

        $this->assertDatabaseHas('contribuables', [
            'id' => $contribuable->id,
            'lien_verification' => null,
        ]);
    }

    public function test_verification_link_validation_and_authorization_rules(): void
    {
        $admin = $this->createUser('admin');
        $contribuableWithoutObligations = Contribuable::create([
            'nom' => 'Sans Obligation',
            'nom_raison_sociale' => 'Sans Obligation',
        ]);
        $contribuableWithObligation = Contribuable::create([
            'nom' => 'Avec Obligation',
            'nom_raison_sociale' => 'Avec Obligation',
        ]);
        $type = TrackedDocType::create(['nom' => 'CNPS', 'periodicite' => 'mensuelle']);
        Obligation::create([
            'contribuable_id' => $contribuableWithObligation->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'M01',
            'statut' => Obligation::STATUT_A_DECLARER,
        ]);

        $this->actingAs($admin)
            ->patchJson('/contribuables/'.$contribuableWithoutObligations->id.'/lien-verification', [
                'lien_verification' => 'https://www.impots.cm',
            ])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => "Créez d'abord une obligation de suivi pour ce contribuable."]);

        $this->patchJson('/contribuables/'.$contribuableWithObligation->id.'/lien-verification', [
            'lien_verification' => 'ftp://invalid.example.test',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['lien_verification']);

        $this->patchJson('/contribuables/'.$contribuableWithObligation->id.'/lien-verification', [
            'lien_verification' => 'pas-une-url',
        ])
            ->assertStatus(422)
            ->assertJsonFragment([
                'Veuillez saisir une URL valide (ex. https://www.impots.cm/...).',
            ]);

        $taxpayerUser = User::create([
            'name' => 'Avec Obligation',
            'email' => 'taxpayer-verif@example.test',
            'password' => Hash::make('password123'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuableWithObligation->id,
        ]);

        $this->actingAs($taxpayerUser)
            ->patchJson('/contribuables/'.$contribuableWithObligation->id.'/lien-verification', [
                'lien_verification' => 'https://www.impots.cm',
            ])
            ->assertForbidden();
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
