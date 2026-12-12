<?php

namespace Tests\Feature;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_can_submit_report_with_valid_photo_and_auto_ticket_code(): void
    {
        Storage::fake('public');

        $pelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $photo = UploadedFile::fake()->image('damage.jpg', 800, 600);

        $response = $this->actingAs($pelapor)->post(route('reports.store'), [
            'category_id' => $category->id,
            'location_id' => $location->id,
            'priority' => ReportPriority::High->value,
            'title' => 'Proyektor Lab Komputasi tidak menyala',
            'description' => 'Lampu indikator merah berkedip terus saat tombol power ditekan.',
            'photo' => $photo,
        ]);

        $report = Report::firstOrFail();

        $response->assertRedirect(route('reports.show', $report));
        $this->assertMatchesRegularExpression('/^FST-\d{4}-\d{4}$/', $report->ticket_code);
        $this->assertSame(ReportStatus::Pending, $report->status);
        $this->assertSame($pelapor->id, $report->user_id);
        Storage::disk('public')->assertExists($report->photo_path);
    }

    public function test_report_upload_rejects_oversized_or_invalid_file_type(): void
    {
        Storage::fake('public');

        $pelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $oversized = UploadedFile::fake()->image('big.png')->size(3000);
        $this->actingAs($pelapor)
            ->post(route('reports.store'), [
                'category_id' => $category->id,
                'location_id' => $location->id,
                'priority' => ReportPriority::Medium->value,
                'title' => 'Test ukuran file',
                'description' => 'Ukuran file melebihi batas 2MB.',
                'photo' => $oversized,
            ])
            ->assertSessionHasErrors('photo');

        $pdf = UploadedFile::fake()->create('document.pdf', 200, 'application/pdf');
        $this->actingAs($pelapor)
            ->post(route('reports.store'), [
                'category_id' => $category->id,
                'location_id' => $location->id,
                'priority' => ReportPriority::Medium->value,
                'title' => 'Test format file',
                'description' => 'Format bukan gambar.',
                'photo' => $pdf,
            ])
            ->assertSessionHasErrors('photo');
    }

    public function test_pelapor_isolation_and_pending_only_edit_delete_with_photo_cleanup(): void
    {
        Storage::fake('public');

        $pelaporA = User::factory()->create(['role' => UserRole::Pelapor]);
        $pelaporB = User::factory()->create(['role' => UserRole::Pelapor]);
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $initialPath = Storage::disk('public')->putFile('reports', UploadedFile::fake()->image('old.png'));
        $report = Report::factory()->create([
            'user_id' => $pelaporA->id,
            'category_id' => $category->id,
            'location_id' => $location->id,
            'photo_path' => $initialPath,
            'status' => ReportStatus::Pending,
        ]);

        // Pelapor B cannot view, edit, or delete Pelapor A's report
        $this->actingAs($pelaporB)->get(route('reports.show', $report))->assertForbidden();
        $this->actingAs($pelaporB)->get(route('reports.edit', $report))->assertForbidden();
        $this->actingAs($pelaporB)->delete(route('reports.destroy', $report))->assertForbidden();

        // Pelapor A can update pending report and replace photo (old photo deleted)
        $newPhoto = UploadedFile::fake()->image('new.jpg');
        $this->actingAs($pelaporA)->put(route('reports.update', $report), [
            'category_id' => $category->id,
            'location_id' => $location->id,
            'priority' => ReportPriority::Urgent->value,
            'title' => 'Judul diperbarui oleh pelapor',
            'description' => 'Deskripsi diperbarui.',
            'photo' => $newPhoto,
        ])->assertRedirect(route('reports.show', $report));

        $report->refresh();
        Storage::disk('public')->assertMissing($initialPath);
        Storage::disk('public')->assertExists($report->photo_path);
        $this->assertSame('Judul diperbarui oleh pelapor', $report->title);

        // Once status becomes in_progress, Pelapor A can no longer edit or delete
        $report->update(['status' => ReportStatus::InProgress]);
        $this->actingAs($pelaporA)->get(route('reports.edit', $report))->assertForbidden();
        $this->actingAs($pelaporA)->delete(route('reports.destroy', $report))->assertForbidden();

        // Revert to pending and verify delete removes file from storage
        $report->update(['status' => ReportStatus::Pending]);
        $currentPhoto = $report->photo_path;
        $this->actingAs($pelaporA)->delete(route('reports.destroy', $report))
            ->assertRedirect(route('reports.history'));

        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
        Storage::disk('public')->assertMissing($currentPhoto);
    }

    public function test_admin_assign_petugas_self_claim_and_status_transitions(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $petugas1 = User::factory()->create(['role' => UserRole::Petugas]);
        $petugas2 = User::factory()->create(['role' => UserRole::Petugas]);
        $pelapor = User::factory()->create(['role' => UserRole::Pelapor]);

        $report = Report::factory()->create([
            'user_id' => $pelapor->id,
            'status' => ReportStatus::Pending,
            'assigned_to' => null,
        ]);

        // Petugas 1 self-claims unassigned pending report
        $this->actingAs($petugas1)
            ->patch(route('reports.claim', $report))
            ->assertRedirect(route('reports.show', $report));
        $this->assertSame($petugas1->id, $report->fresh()->assigned_to);

        // Petugas 2 cannot update status of report assigned to Petugas 1
        $this->actingAs($petugas2)
            ->patch(route('reports.status.update', $report), [
                'status' => ReportStatus::InProgress->value,
            ])
            ->assertForbidden();

        // Admin can reassign to Petugas 2
        $this->actingAs($admin)
            ->patch(route('reports.assign', $report), [
                'assigned_to' => $petugas2->id,
            ])
            ->assertRedirect(route('reports.show', $report));
        $this->assertSame($petugas2->id, $report->fresh()->assigned_to);

        // Petugas 2 moves report to in_progress
        $this->actingAs($petugas2)
            ->patch(route('reports.status.update', $report), [
                'status' => ReportStatus::InProgress->value,
                'status_note' => 'Teknisi sedang menuju lokasi.',
            ])
            ->assertRedirect(route('reports.show', $report));

        $report->refresh();
        $this->assertSame(ReportStatus::InProgress, $report->status);
        $this->assertNotNull($report->processed_at);

        // Petugas 2 resolves report with optional resolution photo
        $resolutionPhoto = UploadedFile::fake()->image('fixed.png');
        $this->actingAs($petugas2)
            ->patch(route('reports.status.update', $report), [
                'status' => ReportStatus::Resolved->value,
                'status_note' => 'Unit sudah diperbaiki dan berfungsi.',
                'resolution_photo' => $resolutionPhoto,
            ])
            ->assertRedirect(route('reports.show', $report));

        $report->refresh();
        $this->assertSame(ReportStatus::Resolved, $report->status);
        $this->assertNotNull($report->resolved_at);
        $this->assertNotNull($report->resolution_photo_path);
        Storage::disk('public')->assertExists($report->resolution_photo_path);
    }

    public function test_rejection_requires_status_note(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $report = Report::factory()->create(['status' => ReportStatus::Pending]);

        $this->actingAs($admin)
            ->patch(route('reports.status.update', $report), [
                'status' => ReportStatus::Rejected->value,
                'status_note' => '',
            ])
            ->assertSessionHasErrors('status_note');

        $this->actingAs($admin)
            ->patch(route('reports.status.update', $report), [
                'status' => ReportStatus::Rejected->value,
                'status_note' => 'Lokasi di luar wewenang FST.',
            ])
            ->assertRedirect(route('reports.show', $report));

        $this->assertSame(ReportStatus::Rejected, $report->fresh()->status);
    }

    public function test_multi_criteria_filters_my_tasks_history_and_pagination_query_string(): void
    {
        $petugas = User::factory()->create(['role' => UserRole::Petugas]);
        $pelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $otherPelapor = User::factory()->create(['role' => UserRole::Pelapor]);

        $catAc = Category::factory()->create(['name_id' => 'AC', 'name_en' => 'Air Conditioning']);
        $catWifi = Category::factory()->create(['name_id' => 'Jaringan', 'name_en' => 'Network']);

        $locA = Location::factory()->create(['building' => 'Gedung A FST']);
        $locB = Location::factory()->create(['building' => 'Gedung B FST']);

        $targetReport = Report::factory()->create([
            'ticket_code' => 'FST-2026-0901',
            'user_id' => $pelapor->id,
            'assigned_to' => $petugas->id,
            'category_id' => $catAc->id,
            'location_id' => $locA->id,
            'title' => 'AC Ruang Rapat Bocor Parah',
            'status' => ReportStatus::InProgress,
            'created_at' => now()->subDays(2),
        ]);

        Report::factory()->create([
            'ticket_code' => 'FST-2026-0902',
            'user_id' => $otherPelapor->id,
            'assigned_to' => null,
            'category_id' => $catWifi->id,
            'location_id' => $locB->id,
            'title' => 'WiFi Koridor Mati',
            'status' => ReportStatus::Pending,
            'created_at' => now()->subDays(10),
        ]);

        // Petugas filters by search + category + building + status + date range + scope=mine
        $this->actingAs($petugas)
            ->get(route('reports.index', [
                'scope' => 'mine',
                'search' => 'FST-2026-0901',
                'category_id' => $catAc->id,
                'building' => 'Gedung A FST',
                'status' => ReportStatus::InProgress->value,
                'date_from' => now()->subDays(3)->toDateString(),
                'date_to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('FST-2026-0901')
            ->assertDontSee('FST-2026-0902');

        // Pelapor history only shows their own reports
        $this->actingAs($pelapor)
            ->get(route('reports.history'))
            ->assertOk()
            ->assertSee('FST-2026-0901')
            ->assertDontSee('FST-2026-0902');

        // Pagination preserves query string
        Report::factory()->count(12)->create([
            'user_id' => $pelapor->id,
            'category_id' => $catAc->id,
            'location_id' => $locA->id,
            'status' => ReportStatus::Pending,
        ]);

        $response = $this->actingAs($pelapor)
            ->get(route('reports.history', ['category_id' => $catAc->id]));
        $response->assertOk();
        $response->assertSee('category_id=' . $catAc->id);
    }
}
