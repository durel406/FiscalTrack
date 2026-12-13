<?php

namespace Tests\Feature;

use App\AppNotification;
use App\Obligation;
use App\Services\FiscalSuiviService;
use App\TrackedDocType;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NotificationSyncTest extends TestCase
{
    use RefreshDatabase;
    public function test_sync_notifications_handles_missing_relations(): void
    {
        $type = TrackedDocType::create([
            'nom' => 'Test Type Inconnu',
            'periodicite' => 'mensuelle',
            'organisme_defaut' => 'DGID',
        ]);

        $obligation = Obligation::create([
            'contribuable_id' => null,
            'tracked_doc_type_id' => $type->id,
            'annee' => 2026,
            'periode' => 'M09',
            'date_limite' => now()->addDays(3)->toDateString(),
            'statut' => 'a_declarer',
            'organisme' => 'DGID',
        ]);

        $service = app(FiscalSuiviService::class);

        $created = $service->syncNotifications();

        $this->assertGreaterThanOrEqual(0, $created);
        $this->assertDatabaseHas('app_notifications', [
            'obligation_id' => $obligation->id,
        ]);
    }

    public function test_notification_bell_loads_unread_items_and_can_mark_them_read(): void
    {
        $user = User::create([
            'name' => 'Admin Notifications',
            'email' => 'notifications@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $notification = AppNotification::create([
            'user_id' => $user->id,
            'type' => 'retard',
            'title' => 'Échéance dépassée',
            'message' => 'Une déclaration est en retard.',
            'dedupe_key' => 'bell-test:unread',
        ]);

        $this->actingAs($user)
            ->getJson(route('notifications.list'))
            ->assertOk()
            ->assertJsonPath('notifications.0.id', $notification->id)
            ->assertJsonPath('notifications.0.unread', true)
            ->assertJsonPath('notifications.0.tone', 'late');

        $this->postJson(route('notifications.readAll'))
            ->assertOk()
            ->assertJsonPath('notifications.0.unread', false);

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
