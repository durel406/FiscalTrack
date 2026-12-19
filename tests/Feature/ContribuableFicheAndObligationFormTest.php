<?php

namespace Tests\Feature;

use App\AppNotification;
use App\Contribuable;
use App\Obligation;
use App\TrackedDocType;
use App\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ContribuableFicheAndObligationFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_obligation_modal_does_not_include_document_name_or_file_upload(): void
    {
        $comptable = $this->createUser('comptable');

        $this->actingAs($comptable)
            ->get(route('declarations.index'))
            ->assertOk()
            ->assertSee('id="ov-modalObligation"', false)
            ->assertSee('id="f-obl-montant"', false)
            ->assertDontSee('id="f-obl-fichier"', false)
            ->assertDontSee('id="f-obl-doc-nom"', false)
            ->assertDontSee('title="Consulter la fiche du contribuable"', false)
            ->assertSee('id="ov-modalContribuableFiche"', false);
    }

    public function test_contribuables_page_renders_fiche_consultation_and_download_actions(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get(route('contribuables.index'))
            ->assertOk()
            ->assertSee('id="ov-modalContribuableFiche"', false)
            ->assertSee('id="ficheDownloadPdfBtn"', false)
            ->assertSee('Télécharger la fiche (PDF)', false)
            ->assertSee('/fiche/download', false);
    }

    public function test_contribuable_detail_returns_full_info_obligations_and_alerts_without_duplicates(): void
    {
        $fiscal = $this->createUser('responsable_fiscal');
        $contribuable = Contribuable::create([
            'nom' => 'SARL Lumière',
            'nom_raison_sociale' => 'SARL Lumière',
            'prenom_sigle' => 'SL',
            'niu' => 'M0987654321Z',
            'email' => 'contact@lumiere.cm',
            'tel' => '+237 699000111',
            'activite_principale' => 'Services informatiques',
            'regime' => 'Réel',
            'centre_rattachement' => 'DGI Douala 1',
            'ville' => 'Douala',
            'quartier' => 'Bonanjo',
            'lieux_dit' => 'Immeuble Étoile',
            'organisme' => 'DGI',
            'lien_verification' => 'https://www.impots.cm/verif/lumiere',
        ]);
        $type = TrackedDocType::create(['nom' => 'TVA', 'periodicite' => 'mensuelle', 'organisme_defaut' => 'DGI']);
        $obligation = Obligation::create([
            'contribuable_id' => $contribuable->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'M04',
            'date_limite' => Carbon::yesterday()->toDateString(),
            'statut' => Obligation::STATUT_A_DECLARER,
            'organisme' => 'DGI',
            'montant' => 250000,
        ]);

        AppNotification::create([
            'obligation_id' => $obligation->id,
            'user_id' => null,
            'contribuable_id' => null,
            'type' => 'retard',
            'title' => 'Échéance dépassée',
            'message' => 'SARL Lumière — TVA (M04 2026) en retard.',
            'dedupe_key' => 'obl:'.$obligation->id.'|retard|test',
        ]);

        // Duplicate alert for the taxpayer portal user should be deduplicated
        $taxpayerUser = User::create([
            'name' => 'SARL Lumière',
            'email' => 'contact@lumiere.cm',
            'password' => Hash::make('password123'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuable->id,
        ]);
        AppNotification::create([
            'obligation_id' => $obligation->id,
            'user_id' => $taxpayerUser->id,
            'contribuable_id' => $contribuable->id,
            'type' => 'retard',
            'title' => 'Échéance dépassée',
            'message' => 'SARL Lumière — TVA (M04 2026) en retard.',
            'dedupe_key' => 'taxpayer:'.$taxpayerUser->id.':obl:'.$obligation->id.'|retard|test',
        ]);

        $response = $this->actingAs($fiscal)
            ->getJson(route('contribuables.show', $contribuable))
            ->assertOk()
            ->assertJsonPath('contribuable.niu', 'M0987654321Z')
            ->assertJsonPath('contribuable.ville', 'Douala')
            ->assertJsonPath('contribuable.lien_verification', 'https://www.impots.cm/verif/lumiere')
            ->assertJsonPath('account.email', 'contact@lumiere.cm')
            ->assertJsonPath('summary.obligations_total', 1)
            ->assertJsonPath('summary.obligations_en_retard', 1)
            ->assertJsonPath('summary.alerts_count', 1)
            ->assertJsonCount(1, 'obligations')
            ->assertJsonCount(1, 'alerts');

        $this->assertSame('SARL Lumière — TVA (M04 2026) en retard.', $response->json('alerts.0.text'));
    }

    public function test_staff_can_download_contribuable_fiche_pdf_and_taxpayer_cannot(): void
    {
        $comptable = $this->createUser('comptable');
        $contribuable = Contribuable::create([
            'nom' => 'Société Atlantique',
            'nom_raison_sociale' => 'Société Atlantique',
            'niu' => 'M0111222333A',
            'email' => 'atlantique@example.test',
            'ville' => 'Yaoundé',
            'lien_verification' => 'https://www.impots.cm/verif/atlantique',
        ]);
        $type = TrackedDocType::create(['nom' => 'IGS', 'periodicite' => 'trimestrielle']);
        $obligation = Obligation::create([
            'contribuable_id' => $contribuable->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'T1',
            'date_limite' => Carbon::today()->toDateString(),
            'statut' => Obligation::STATUT_A_DECLARER,
            'organisme' => 'DGI',
        ]);
        AppNotification::create([
            'obligation_id' => $obligation->id,
            'contribuable_id' => $contribuable->id,
            'type' => 'aujourdhui',
            'title' => "Échéance aujourd'hui",
            'message' => 'Société Atlantique — IGS arrive à échéance aujourd\'hui.',
            'dedupe_key' => 'obl:'.$obligation->id.'|aujourdhui|test',
        ]);

        $response = $this->actingAs($comptable)
            ->get(route('contribuables.fiche.download', $contribuable))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $disposition = (string) $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment;', $disposition);
        $this->assertStringContainsString('fiche-societe-atlantique-'.$contribuable->id.'.pdf', $disposition);

        $pdfContent = $response->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $pdfContent);
        $this->assertStringContainsString('%%EOF', $pdfContent);
        $this->assertStringContainsString('M0111222333A', $pdfContent);

        $taxpayerUser = User::create([
            'name' => 'Société Atlantique',
            'email' => 'atlantique@example.test',
            'password' => Hash::make('password123'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuable->id,
        ]);

        $this->actingAs($taxpayerUser)
            ->get(route('contribuables.fiche.download', $contribuable))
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
