<?php

namespace Database\Factories;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => UserRole::Pelapor]),
            'assigned_to' => null,
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(2),
            'photo_path' => 'reports/sample-damage.png',
            'resolution_photo_path' => null,
            'priority' => fake()->randomElement(ReportPriority::cases()),
            'status' => ReportStatus::Pending,
            'status_note' => null,
            'processed_at' => null,
            'resolved_at' => null,
        ];
    }

    public function inProgress(?User $assignee = null): static
    {
        return $this->state(fn () => [
            'status' => ReportStatus::InProgress,
            'assigned_to' => $assignee?->id ?? User::factory()->state(['role' => UserRole::Petugas]),
            'processed_at' => now()->subHours(4),
            'status_note' => 'Sedang dilakukan pengecekan komponen oleh teknisi.',
        ]);
    }

    public function resolved(?User $assignee = null): static
    {
        return $this->state(fn () => [
            'status' => ReportStatus::Resolved,
            'assigned_to' => $assignee?->id ?? User::factory()->state(['role' => UserRole::Petugas]),
            'processed_at' => now()->subDays(2),
            'resolved_at' => now()->subDay(),
            'status_note' => 'Perbaikan selesai dilakukan dan fasilitas kembali normal.',
            'resolution_photo_path' => 'reports/sample-resolved.png',
        ]);
    }

    public function rejected(?User $assignee = null): static
    {
        return $this->state(fn () => [
            'status' => ReportStatus::Rejected,
            'assigned_to' => $assignee?->id ?? User::factory()->state(['role' => UserRole::Petugas]),
            'resolved_at' => now()->subDay(),
            'status_note' => 'Laporan duplikat atau lokasi di luar cakupan fasilitas FST.',
        ]);
    }
}
