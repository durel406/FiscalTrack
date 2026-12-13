<?php

namespace Tests\Feature;

use App\Document;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentBulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_bulk_delete_actions_on_documents_and_archives(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get('/documents')
            ->assertOk()
            ->assertSee("runDocumentBulk('delete','docTbody')", false);

        $this->actingAs($admin)
            ->get('/archives')
            ->assertOk()
            ->assertSee("runDocumentBulk('delete','archiveTbody')", false);
    }

    public function test_non_admin_does_not_see_bulk_delete_actions(): void
    {
        $accountant = $this->createUser('comptable');

        $this->actingAs($accountant)
            ->get('/documents')
            ->assertOk()
            ->assertDontSee("runDocumentBulk('delete','docTbody')", false);

        $this->actingAs($accountant)
            ->get('/archives')
            ->assertOk()
            ->assertDontSee("runDocumentBulk('delete','archiveTbody')", false);
    }

    public function test_admin_can_delete_multiple_documents_and_their_files(): void
    {
        Storage::fake('local');
        $admin = $this->createUser('admin');
        $documents = collect(['one.pdf', 'two.pdf'])->map(function ($fileName) {
            $path = 'documents/'.$fileName;
            Storage::disk('local')->put($path, 'test content');

            return Document::create([
                'nom' => $fileName,
                'fichier_path' => $path,
            ]);
        });

        $this->actingAs($admin)
            ->postJson('/documents/bulk', [
                'action' => 'delete',
                'ids' => $documents->pluck('id')->all(),
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 2]);

        foreach ($documents as $document) {
            $this->assertDatabaseMissing('documents', ['id' => $document->id]);
            $this->assertFalse(Storage::disk('local')->exists($document->fichier_path));
        }
    }

    private function createUser($role): User
    {
        return User::create([
            'name' => 'Test '.$role,
            'email' => $role.'@example.test',
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => 'active',
        ]);
    }
}
