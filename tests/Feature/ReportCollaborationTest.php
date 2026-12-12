<?php

namespace Tests\Feature;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\ReportRating;
use App\Models\User;
use App\Notifications\ReportCommentedNotification;
use App\Notifications\ReportCreatedNotification;
use App\Notifications\ReportStatusUpdatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportCollaborationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_roles_can_comment_and_other_pelapor_is_forbidden(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Pelapor]);
        $otherPelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $petugas = User::factory()->create(['role' => UserRole::Petugas]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $report = Report::factory()->create([
            'user_id' => $owner->id,
            'assigned_to' => $petugas->id,
            'status' => ReportStatus::InProgress,
        ]);

        $this->actingAs($owner)
            ->post(route('reports.comments.store', $report), [
                'body' => 'Apakah teknisi sudah mengecek ruangannya?',
            ])
            ->assertRedirect();

        $this->actingAs($petugas)
            ->post(route('reports.comments.store', $report), [
                'body' => 'Sudah, sedang penggantian komponen.',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('reports.comments.store', $report), [
                'body' => 'Mohon update setelah selesai.',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('report_comments', 3);

        $this->actingAs($otherPelapor)
            ->post(route('reports.comments.store', $report), [
                'body' => 'Komentar tidak sah dari pelapor lain.',
            ])
            ->assertForbidden();
    }

    public function test_only_admin_can_delete_human_comments_and_not_status_logs(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Pelapor]);
        $petugas = User::factory()->create(['role' => UserRole::Petugas]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $report = Report::factory()->create(['user_id' => $owner->id]);

        $humanComment = ReportComment::create([
            'report_id' => $report->id,
            'user_id' => $owner->id,
            'body' => 'Komentar biasa.',
            'is_status_update' => false,
        ]);

        $statusLog = ReportComment::create([
            'report_id' => $report->id,
            'user_id' => $petugas->id,
            'body' => 'Status berubah.',
            'is_status_update' => true,
        ]);

        $this->actingAs($owner)
            ->delete(route('reports.comments.destroy', [$report, $humanComment]))
            ->assertForbidden();

        $this->actingAs($petugas)
            ->delete(route('reports.comments.destroy', [$report, $humanComment]))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('reports.comments.destroy', [$report, $statusLog]))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('reports.comments.destroy', [$report, $humanComment]))
            ->assertRedirect();

        $this->assertDatabaseMissing('report_comments', ['id' => $humanComment->id]);
        $this->assertDatabaseHas('report_comments', ['id' => $statusLog->id]);
    }

    public function test_status_update_creates_automatic_comment_log_and_notifies_reporter(): void
    {
        $reporter = User::factory()->create(['role' => UserRole::Pelapor]);
        $petugas = User::factory()->create(['role' => UserRole::Petugas]);

        $report = Report::factory()->create([
            'user_id' => $reporter->id,
            'assigned_to' => $petugas->id,
            'status' => ReportStatus::Pending,
        ]);

        $this->actingAs($petugas)
            ->patch(route('reports.status.update', $report), [
                'status' => ReportStatus::InProgress->value,
                'status_note' => 'Tim teknisi sedang menuju lokasi.',
            ])
            ->assertRedirect(route('reports.show', $report));

        $log = ReportComment::where('report_id', $report->id)->firstOrFail();
        $this->assertTrue($log->is_status_update);
        $this->assertSame($petugas->id, $log->user_id);
        $this->assertStringContainsString('Tim teknisi sedang menuju lokasi.', $log->body);

        $this->assertSame(1, $reporter->unreadNotifications()->count());
        $notification = $reporter->notifications()->firstOrFail();
        $this->assertSame(ReportStatusUpdatedNotification::class, $notification->type);
        $this->assertSame($report->id, $notification->data['report_id']);
        $this->assertSame(ReportStatus::InProgress->value, $notification->data['status']);
    }

    public function test_report_creation_and_comments_dispatch_database_notifications(): void
    {
        Storage::fake('public');

        $pelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $petugas = User::factory()->create(['role' => UserRole::Petugas, 'is_active' => true]);
        $otherPelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $this->actingAs($pelapor)
            ->post(route('reports.store'), [
                'category_id' => $category->id,
                'location_id' => $location->id,
                'priority' => ReportPriority::High->value,
                'title' => 'AC Ruang Seminar mati total',
                'description' => 'Unit AC tidak merespons remote sejak pagi.',
                'photo' => UploadedFile::fake()->image('ac.jpg'),
            ])
            ->assertRedirect();

        $report = Report::firstOrFail();

        $this->assertSame(1, $admin->unreadNotifications()->where('type', ReportCreatedNotification::class)->count());
        $this->assertSame(1, $petugas->unreadNotifications()->where('type', ReportCreatedNotification::class)->count());
        $this->assertSame(0, $otherPelapor->notifications()->count());

        $report->update(['assigned_to' => $petugas->id]);

        // Pelapor comments -> notifies assigned Petugas & Admin
        $this->actingAs($pelapor)
            ->post(route('reports.comments.store', $report), [
                'body' => 'Mohon segera dicek sebelum acara dimulai.',
            ])
            ->assertRedirect();

        $this->assertSame(1, $petugas->unreadNotifications()->where('type', ReportCommentedNotification::class)->count());
        $this->assertSame(1, $admin->unreadNotifications()->where('type', ReportCommentedNotification::class)->count());
        $this->assertSame(0, $pelapor->unreadNotifications()->where('type', ReportCommentedNotification::class)->count());

        // Petugas comments -> notifies Pelapor
        $this->actingAs($petugas)
            ->post(route('reports.comments.store', $report), [
                'body' => 'Baik, kami sedang menuju ruang seminar.',
            ])
            ->assertRedirect();

        $this->assertSame(1, $pelapor->unreadNotifications()->where('type', ReportCommentedNotification::class)->count());
    }

    public function test_user_can_mark_single_and_all_notifications_as_read(): void
    {
        $pelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $otherUser = User::factory()->create(['role' => UserRole::Pelapor]);
        $petugas = User::factory()->create(['role' => UserRole::Petugas]);
        $report = Report::factory()->create(['user_id' => $pelapor->id]);

        Notification::send($pelapor, new ReportStatusUpdatedNotification($report, ReportStatus::InProgress, $petugas));
        Notification::send($pelapor, new ReportStatusUpdatedNotification($report, ReportStatus::Resolved, $petugas));

        $this->assertSame(2, $pelapor->unreadNotifications()->count());

        $firstNotification = $pelapor->notifications()->firstOrFail();

        // Another user cannot mark pelapor's notification as read
        $this->actingAs($otherUser)
            ->patch(route('notifications.read', $firstNotification->id))
            ->assertNotFound();

        // Owner marks single notification as read and redirects to report
        $this->actingAs($pelapor)
            ->patch(route('notifications.read', $firstNotification->id), [
                'redirect_to_report' => 1,
            ])
            ->assertRedirect(route('reports.show', $report));

        $this->assertSame(1, $pelapor->unreadNotifications()->count());

        // Owner marks all remaining notifications as read
        $this->actingAs($pelapor)
            ->patch(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $pelapor->unreadNotifications()->count());
    }

    public function test_pelapor_owner_can_rate_resolved_report_once_and_non_eligible_requests_are_rejected(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Pelapor]);
        $otherPelapor = User::factory()->create(['role' => UserRole::Pelapor]);
        $petugas = User::factory()->create(['role' => UserRole::Petugas]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $pendingReport = Report::factory()->create([
            'user_id' => $owner->id,
            'status' => ReportStatus::Pending,
        ]);

        // Cannot rate non-resolved report
        $this->actingAs($owner)
            ->post(route('reports.ratings.store', $pendingReport), [
                'rating' => 5,
                'feedback' => 'Belum selesai.',
            ])
            ->assertForbidden();

        $resolvedReport = Report::factory()->create([
            'user_id' => $owner->id,
            'status' => ReportStatus::Resolved,
        ]);

        // Other pelapor, petugas, and admin cannot submit rating
        $this->actingAs($otherPelapor)
            ->post(route('reports.ratings.store', $resolvedReport), ['rating' => 5])
            ->assertForbidden();

        $this->actingAs($petugas)
            ->post(route('reports.ratings.store', $resolvedReport), ['rating' => 5])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('reports.ratings.store', $resolvedReport), ['rating' => 5])
            ->assertForbidden();

        // Invalid score rejected
        $this->actingAs($owner)
            ->post(route('reports.ratings.store', $resolvedReport), ['rating' => 6])
            ->assertSessionHasErrors('rating');

        // Valid rating accepted
        $this->actingAs($owner)
            ->post(route('reports.ratings.store', $resolvedReport), [
                'rating' => 5,
                'feedback' => 'Perbaikan cepat dan rapi.',
            ])
            ->assertRedirect(route('reports.show', $resolvedReport));

        $this->assertDatabaseHas('report_ratings', [
            'report_id' => $resolvedReport->id,
            'user_id' => $owner->id,
            'rating' => 5,
            'feedback' => 'Perbaikan cepat dan rapi.',
        ]);

        // Duplicate rating is forbidden
        $this->actingAs($owner)
            ->post(route('reports.ratings.store', $resolvedReport), [
                'rating' => 4,
                'feedback' => 'Coba nilai ulang.',
            ])
            ->assertForbidden();

        $this->assertSame(1, ReportRating::where('report_id', $resolvedReport->id)->count());

        // Rating summary renders on detail page
        $this->actingAs($owner)
            ->get(route('reports.show', $resolvedReport))
            ->assertOk()
            ->assertSee('5.0 / 5')
            ->assertSee('Perbaikan cepat dan rapi.');
    }
}
