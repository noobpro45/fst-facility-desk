<?php

namespace Tests\Unit;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class EnumTransitionTest extends TestCase
{
    public function test_report_status_transitions_follow_roadmap_rules(): void
    {
        $this->assertTrue(ReportStatus::Pending->canTransitionTo(ReportStatus::InProgress));
        $this->assertTrue(ReportStatus::Pending->canTransitionTo(ReportStatus::Rejected));
        $this->assertFalse(ReportStatus::Pending->canTransitionTo(ReportStatus::Resolved));

        $this->assertTrue(ReportStatus::InProgress->canTransitionTo(ReportStatus::Resolved));
        $this->assertTrue(ReportStatus::InProgress->canTransitionTo(ReportStatus::Rejected));
        $this->assertFalse(ReportStatus::InProgress->canTransitionTo(ReportStatus::Pending));

        $this->assertFalse(ReportStatus::Resolved->canTransitionTo(ReportStatus::InProgress));
        $this->assertFalse(ReportStatus::Rejected->canTransitionTo(ReportStatus::InProgress));
    }

    public function test_enum_backing_values_match_database_schema(): void
    {
        $this->assertSame(['admin', 'petugas', 'pelapor'], array_column(UserRole::cases(), 'value'));
        $this->assertSame(['pending', 'in_progress', 'resolved', 'rejected'], array_column(ReportStatus::cases(), 'value'));
        $this->assertSame(['low', 'medium', 'high', 'urgent'], array_column(ReportPriority::cases(), 'value'));
    }
}
