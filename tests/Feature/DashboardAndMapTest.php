<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportRating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAndMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_role_adaptive_bento_stats_and_chart_payloads(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas1 = User::factory()->petugas()->create();
        $petugas2 = User::factory()->petugas()->create();
        $pelapor1 = User::factory()->pelapor()->create();
        $pelapor2 = User::factory()->pelapor()->create();

        $categoryA = Category::factory()->create([
            'name_id' => 'Proyektor',
            'name_en' => 'Projector',
        ]);
        $categoryB = Category::factory()->create([
            'name_id' => 'Jaringan Internet',
            'name_en' => 'Internet Network',
        ]);
        $location = Location::factory()->create([
            'code' => 'FST-U-204',
            'building' => 'Gedung Utama FST',
            'latitude' => -6.3061480,
            'longitude' => 106.7528450,
        ]);

        // Pelapor 1 resolved report (assigned to Petugas 1) + 5-star rating
        $report1 = Report::factory()->create([
            'ticket_code' => 'FST-2026-0101',
            'user_id' => $pelapor1->id,
            'assigned_to' => $petugas1->id,
            'category_id' => $categoryA->id,
            'location_id' => $location->id,
            'title' => 'Laporan Milik Pelapor Satu',
            'status' => ReportStatus::Resolved,
        ]);
        ReportRating::create([
            'report_id' => $report1->id,
            'user_id' => $pelapor1->id,
            'rating' => 5,
            'feedback' => 'Sangat memuaskan',
        ]);

        // Pelapor 2 in-progress report (assigned to Petugas 2)
        Report::factory()->create([
            'ticket_code' => 'FST-2026-0102',
            'user_id' => $pelapor2->id,
            'assigned_to' => $petugas2->id,
            'category_id' => $categoryB->id,
            'location_id' => $location->id,
            'title' => 'Laporan Rahasia Pelapor Dua',
            'status' => ReportStatus::InProgress,
        ]);

        // Unassigned pending report in queue
        Report::factory()->create([
            'ticket_code' => 'FST-2026-0103',
            'user_id' => $pelapor2->id,
            'assigned_to' => null,
            'category_id' => $categoryA->id,
            'location_id' => $location->id,
            'title' => 'Antrean Umum Belum Bertuan',
            'status' => ReportStatus::Pending,
        ]);

        // 1. Admin sees global counts (3 total), rating 5.0, Chart.js canvases, and all recent tickets
        $adminResponse = $this->actingAs($admin)->get(route('dashboard'));
        $adminResponse->assertOk()
            ->assertSee('id="reports-status-chart"', false)
            ->assertSee('id="reports-category-chart"', false)
            ->assertSee('FST-2026-0101')
            ->assertSee('FST-2026-0102')
            ->assertSee('FST-2026-0103')
            ->assertSee('5.0');

        // 2. Petugas 1 sees operational scope (their assigned FST-2026-0101 + unassigned queue FST-2026-0103, not Petugas 2's ticket)
        $petugasResponse = $this->actingAs($petugas1)->get(route('dashboard'));
        $petugasResponse->assertOk()
            ->assertSee('id="reports-status-chart"', false)
            ->assertSee('FST-2026-0101')
            ->assertSee('FST-2026-0103')
            ->assertDontSee('Laporan Rahasia Pelapor Dua');

        // 3. Pelapor 1 sees strictly their own personal submission (FST-2026-0101) and never sees Pelapor 2's tickets
        $pelaporResponse = $this->actingAs($pelapor1)->get(route('dashboard'));
        $pelaporResponse->assertOk()
            ->assertSee('id="reports-status-chart"', false)
            ->assertSee('FST-2026-0101')
            ->assertSee('Laporan Milik Pelapor Satu')
            ->assertDontSee('FST-2026-0102')
            ->assertDontSee('Laporan Rahasia Pelapor Dua')
            ->assertDontSee('FST-2026-0103');
    }

    public function test_report_detail_displays_coordinate_embed_map_fallback_and_supports_api_key(): void
    {
        config(['services.google_maps.api_key' => '']);

        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create([
            'code' => 'PLT-201',
            'latitude' => -6.3064000,
            'longitude' => 106.7534000,
        ]);
        $report = Report::factory()->create([
            'user_id' => $pelapor->id,
            'location_id' => $location->id,
        ]);

        // Fallback mode without API key renders Google Maps coordinate embed iframe
        $this->actingAs($pelapor)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('https://maps.google.com/maps?q=-6.3064000,106.7534000&z=18&output=embed')
            ->assertDontSee('maps.googleapis.com/maps/api/js', false);

        // Configured API key mode loads Google Maps JS API alongside fallback iframe
        config(['services.google_maps.api_key' => 'TEST_GMAPS_KEY_123']);

        $this->actingAs($pelapor)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('maps.googleapis.com/maps/api/js?key=TEST_GMAPS_KEY_123', false)
            ->assertSee('id="report-detail-google-map"', false);
    }

    public function test_campus_facility_map_displays_locations_active_counts_and_enforces_ticket_privacy(): void
    {
        config(['services.google_maps.api_key' => '']);

        $admin = User::factory()->admin()->create();
        $pelapor1 = User::factory()->pelapor()->create();
        $pelapor2 = User::factory()->pelapor()->create();

        $locActive = Location::factory()->create([
            'code' => 'FST-U-201',
            'building' => 'Gedung Utama FST',
            'room' => 'Ruang Teater FST',
            'latitude' => -6.3061250,
            'longitude' => 106.7528250,
        ]);
        $locClear = Location::factory()->create([
            'code' => 'PLT-401',
            'building' => 'Gedung Pusat Laboratorium Terpadu (PLT)',
            'room' => 'Lab Fisika Lanjutan & Kimia Dasar',
            'latitude' => -6.3064720,
            'longitude' => 106.7534700,
        ]);

        Report::factory()->create([
            'ticket_code' => 'FST-2026-0201',
            'user_id' => $pelapor1->id,
            'location_id' => $locActive->id,
            'title' => 'AC Bocor Pelapor Satu',
            'status' => ReportStatus::InProgress,
        ]);

        Report::factory()->create([
            'ticket_code' => 'FST-2026-0202',
            'user_id' => $pelapor2->id,
            'location_id' => $locActive->id,
            'title' => 'Keluhan Privat Pelapor Dua',
            'status' => ReportStatus::Pending,
        ]);

        // Admin sees all locations, embed fallback mode badge, and both active ticket titles
        $this->actingAs($admin)
            ->get(route('maps.index', ['location' => 'FST-U-201']))
            ->assertOk()
            ->assertSee('FST-U-201')
            ->assertSee('PLT-401')
            ->assertSee('AC Bocor Pelapor Satu')
            ->assertSee('Keluhan Privat Pelapor Dua')
            ->assertSee('output=embed', false);

        // Pelapor 1 sees all campus locations and aggregate active counts, but only their own ticket details
        $this->actingAs($pelapor1)
            ->get(route('maps.index', ['location' => 'FST-U-201']))
            ->assertOk()
            ->assertSee('FST-U-201')
            ->assertSee('PLT-401')
            ->assertSee('AC Bocor Pelapor Satu')
            ->assertDontSee('Keluhan Privat Pelapor Dua');

        // Switching to English renders localized map headings
        $this->actingAs($pelapor1)
            ->withSession(['locale' => 'en'])
            ->get(route('maps.index'))
            ->assertOk()
            ->assertSee('Campus Facility Map')
            ->assertSee('Coordinate Embed Map Mode');
    }
}
