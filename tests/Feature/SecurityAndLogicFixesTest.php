<?php

namespace Tests\Feature;

use App\Contribuable;
use App\Document;
use App\EmailDelivery;
use App\Mail\AlerteContribuableMail;
use App\Obligation;
use App\Services\MailDeliveryService;
use App\TrackedDocType;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndLogicFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_explains_the_required_email_identifier_format_in_french(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Identifiant attendu : votre adresse e-mail complète')
            ->assertSee('nom@entreprise.com');

        $this->from(route('login'))
            ->post(route('login'), [])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Veuillez saisir votre identifiant (adresse e-mail).',
                'password' => 'Veuillez saisir votre mot de passe.',
            ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'identifiant-invalide',
                'password' => 'password123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Le format de l’identifiant est invalide. Saisissez une adresse complète, par exemple nom@entreprise.com.',
            ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'personne@example.test',
                'password' => 'password123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Identifiant ou mot de passe incorrect. Vérifiez le format de l’adresse e-mail (ex. nom@entreprise.com) et réessayez.',
            ]);
    }

    public function test_suspended_user_loses_session_access_immediately(): void
    {
        $user = User::create([
            'name' => 'Comptable Test',
            'email' => 'comptable@example.test',
            'password' => Hash::make('password123'),
            'role' => 'comptable',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get('/dashboard')->assertOk();

        $user->status = 'inactive';
        $user->save();

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_updating_contribuable_email_sends_new_activation_email(): void
    {
        Mail::fake();

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $contribuable = Contribuable::create([
            'nom' => 'SARL Alpha',
            'nom_raison_sociale' => 'SARL Alpha',
            'email' => 'old@example.test',
        ]);

        $taxpayerUser = User::create([
            'name' => 'SARL Alpha',
            'email' => 'old@example.test',
            'password' => Hash::make('password123'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuable->id,
            'must_change_password' => false,
        ]);

        app(MailDeliveryService::class)->notifyTaxpayerAccountCreated($taxpayerUser);
        Mail::assertSent(AlerteContribuableMail::class, 1);

        $this->actingAs($admin)
            ->putJson('/contribuables/'.$contribuable->id, [
                'nom_raison_sociale' => 'SARL Alpha',
                'email' => 'new@example.test',
            ])
            ->assertOk();

        $this->assertDatabaseHas('users', [
            'id' => $taxpayerUser->id,
            'email' => 'new@example.test',
            'must_change_password' => 0,
        ]);
        $this->assertSame(2, EmailDelivery::where('user_id', $taxpayerUser->id)->count());
        Mail::assertSent(AlerteContribuableMail::class, 2);
    }

    public function test_new_taxpayer_account_receives_admin_entered_password_by_email(): void
    {
        Mail::fake();

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $contribuable = Contribuable::create([
            'nom' => 'SARL Gamma',
            'nom_raison_sociale' => 'SARL Gamma',
            'email' => 'gamma@example.test',
        ]);

        $response = $this->actingAs($admin)->postJson('/users', [
            'email' => 'gamma@example.test',
            'role' => 'Contribuable',
            'statut' => 'active',
            'contribuable_id' => $contribuable->id,
            'password' => 'Temporary123',
        ])->assertCreated()->assertJsonPath('activation_email_sent', true);

        $taxpayerUser = User::where('email', 'gamma@example.test')->firstOrFail();
        $this->assertFalse($taxpayerUser->must_change_password);

        $initialPassword = null;
        Mail::assertSent(AlerteContribuableMail::class, function (AlerteContribuableMail $mail) use ($taxpayerUser, &$initialPassword) {
            preg_match('/Mot de passe temporaire : ([A-Za-z0-9]+)\./', $mail->messageAlerte, $matches);
            $initialPassword = $matches[1] ?? null;

            return strpos($mail->messageAlerte, $taxpayerUser->email) !== false
                && $initialPassword === 'Temporary123'
                && Hash::check($initialPassword, $taxpayerUser->password)
                && $mail->lien === url('/login');
        });

        $taxpayerUser->must_change_password = true;
        $taxpayerUser->save();
        $this->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->post(route('login'), [
            'email' => $taxpayerUser->email,
            'password' => $initialPassword,
        ])->assertRedirect(route('accueil'));
        $this->get(route('accueil'))
            ->assertOk()
            ->assertSee('Mon espace')
            ->assertSee('Alertes et documents')
            ->assertSee(route('contribuable.portal'));
    }

    public function test_staff_login_redirects_to_role_welcome_page(): void
    {
        $user = User::create([
            'name' => 'Comptable Test',
            'email' => 'comptable@example.test',
            'password' => Hash::make('password123'),
            'role' => 'comptable',
            'status' => 'active',
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('accueil'));

        $this->get(route('accueil'))
            ->assertOk()
            ->assertSee('Applications')
            ->assertSee('Tableau de bord')
            ->assertSee(route('dashboard'))
            ->assertSee('id="appSidebar"', false)
            ->assertSee('id="appMenuToggle"', false)
            ->assertSee('class="sidebar-logout"', false)
            ->assertSee('Se déconnecter')
            ->assertSee('data-logout-confirm', false)
            ->assertSee('id="appDialog"', false)
            ->assertDontSee('logout-button', false);
    }

    public function test_new_entry_forms_have_no_preselected_business_values(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('declarations.index'))
            ->assertOk()
            ->assertSee('<option value="" selected>Sélectionner une période</option>', false)
            ->assertSee("document.getElementById('f-obl-annee').value = '';", false)
            ->assertDontSee("document.getElementById('f-obl-periode').value = 'T1'", false);

        $this->get(route('declarations.types'))
            ->assertOk()
            ->assertSee('<option value="" selected>Sélectionner une périodicité</option>', false)
            ->assertDontSee("document.getElementById('f-tracked-periodicite').value = t ? (t.periodicite || 'libre') : 'trimestrielle'", false);

        $this->get(route('documents.index'))
            ->assertOk()
            ->assertSee('<option value="" selected>Sélectionner un type</option>', false);

        $this->get(route('comptes.index'))
            ->assertOk()
            ->assertSee('<option value="" selected>Sélectionner un rôle</option>', false)
            ->assertSee('<option value="" selected>Sélectionner un statut</option>', false)
            ->assertSee("document.getElementById('f-user-role').value = '';", false)
            ->assertDontSee("document.getElementById('f-user-role').value = 'Comptable'", false);
    }

    public function test_comptable_sees_the_shared_declarations_menu_and_global_search_access(): void
    {
        $user = User::create([
            'name' => 'Comptable Test',
            'email' => 'comptable@example.test',
            'password' => Hash::make('password123'),
            'role' => 'comptable',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="menuToggle"', false)
            ->assertSee('aria-controls="sidebar"', false)
            ->assertSee('data-roles="admin,comptable,fiscal"', false)
            ->assertSee('"declarations":["admin","comptable","fiscal"]', false)
            ->assertSee("if(canAccessSection('declarations', role))", false)
            ->assertSee('data-logout-confirm', false)
            ->assertSee('id="appDialog"', false)
            ->assertSee('<a class="kpi kpi-link" href="'.route('declarations.index').'">', false)
            ->assertSee('<a class="kpi kpi-link" href="'.route('contribuables.index').'">', false)
            ->assertSee('<a class="kpi kpi-link" href="'.route('documents.index').'">', false);

        $this->get(route('declarations.index'))->assertOk();
    }

    public function test_fiscal_dashboard_kpis_only_link_to_permitted_modules(): void
    {
        $user = User::create([
            'name' => 'Responsable Fiscal',
            'email' => 'fiscal@example.test',
            'password' => Hash::make('password123'),
            'role' => 'responsable_fiscal',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<a class="kpi kpi-link" href="'.route('declarations.index').'">', false)
            ->assertDontSee('<a class="kpi kpi-link" href="'.route('contribuables.index').'"', false)
            ->assertDontSee('<a class="kpi kpi-link" href="'.route('documents.index').'"', false);
    }

    public function test_guest_sees_the_animated_fiscaltrack_entry_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('FiscalTrack')
            ->assertSee(route('login'))
            ->assertSee('Continuer vers la connexion');
    }

    public function test_taxpayer_can_optionally_change_password_from_portal(): void
    {
        $contribuable = Contribuable::create([
            'nom' => 'Entreprise Delta',
            'nom_raison_sociale' => 'Entreprise Delta',
            'email' => 'delta@example.test',
        ]);
        $user = User::create([
            'name' => 'Entreprise Delta',
            'email' => 'delta@example.test',
            'password' => Hash::make('temporary123'),
            'role' => 'contribuable',
            'status' => 'active',
            'contribuable_id' => $contribuable->id,
        ]);

        $this->actingAs($user)
            ->get(route('contribuable.portal'))
            ->assertOk()
            ->assertSee('Votre activité, en un coup d’œil')
            ->assertSee('Consulter mes obligations')
            ->assertSee('Mes justificatifs')
            ->assertSee('Changer mon mot de passe')
            ->assertSee('data-logout-confirm', false)
            ->assertSee('id="appDialog"', false);

        $this->actingAs($user)
            ->putJson(route('contribuable.password.update'), [
                'current_password' => 'temporary123',
                'password' => 'newsecure123',
                'password_confirmation' => 'newsecure123',
            ])
            ->assertOk()
            ->assertJson(['message' => 'Mot de passe modifié avec succès.']);

        $this->assertTrue(Hash::check('newsecure123', $user->fresh()->password));
    }

    public function test_archiving_and_restoring_justificatif_updates_linked_obligation_status(): void
    {
        Storage::fake('local');
        Mail::fake();

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $contribuable = Contribuable::create([
            'nom' => 'Entreprise Beta',
            'nom_raison_sociale' => 'Entreprise Beta',
        ]);
        $type = TrackedDocType::create(['nom' => 'TVA', 'periodicite' => 'mensuelle']);
        $obligation = Obligation::create([
            'contribuable_id' => $contribuable->id,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'M01',
            'statut' => Obligation::STATUT_A_DECLARER,
        ]);

        $this->actingAs($admin)
            ->post('/obligations/'.$obligation->id.'/justificatif', [
                'fichier' => UploadedFile::fake()->create('quittance.pdf', 100, 'application/pdf'),
            ])
            ->assertCreated();

        $document = Document::where('obligation_id', $obligation->id)->firstOrFail();
        $this->assertSame(Obligation::STATUT_JUSTIFICATIF, $obligation->fresh()->statut);

        $this->patchJson('/documents/'.$document->id.'/archive')->assertOk();
        $this->assertSame(Obligation::STATUT_A_DECLARER, $obligation->fresh()->statut);

        $this->patchJson('/documents/'.$document->id.'/restore')->assertOk();
        $this->assertSame(Obligation::STATUT_JUSTIFICATIF, $obligation->fresh()->statut);
    }

    public function test_profile_password_requires_at_least_eight_characters(): void
    {
        $user = User::create([
            'name' => 'Comptable Test',
            'email' => 'comptable@example.test',
            'password' => Hash::make('current123'),
            'role' => 'comptable',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->putJson('/profile/password', [
                'current_password' => 'current123',
                'password' => 'short1',
                'password_confirmation' => 'short1',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_forgot_password_does_not_reveal_whether_email_exists(): void
    {
        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'unknown@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'Si cette adresse correspond à un compte, un lien de réinitialisation a été envoyé.');
    }
}
