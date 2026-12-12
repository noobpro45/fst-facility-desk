<?php

namespace App\Models;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'user_id',
        'assigned_to',
        'category_id',
        'location_id',
        'title',
        'description',
        'photo_path',
        'resolution_photo_path',
        'priority',
        'status',
        'status_note',
        'processed_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'priority' => ReportPriority::class,
            'status' => ReportStatus::class,
            'processed_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Report $report): void {
            if (blank($report->ticket_code)) {
                $report->ticket_code = static::generateTicketCode();
            }

            if (blank($report->status)) {
                $report->status = ReportStatus::Pending;
            }

            if (blank($report->priority)) {
                $report->priority = ReportPriority::Medium;
            }
        });
    }

    public static function generateTicketCode(?int $year = null): string
    {
        $year = $year ?? (int) now()->format('Y');
        $prefix = "FST-{$year}-";

        $latestCode = static::query()
            ->where('ticket_code', 'like', "{$prefix}%")
            ->orderByDesc('ticket_code')
            ->value('ticket_code');

        $nextNumber = 1;
        if ($latestCode !== null && preg_match('/-(\d+)$/', $latestCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('%s%04d', $prefix, $nextNumber);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ReportComment::class)->orderBy('created_at')->orderBy('id');
    }

    public function rating(): HasOne
    {
        return $this->hasOne(ReportRating::class);
    }

    public function photoUrl(): string
    {
        return Storage::disk('public')->url($this->photo_path);
    }

    public function resolutionPhotoUrl(): ?string
    {
        if (blank($this->resolution_photo_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->resolution_photo_path);
    }

    public function isPending(): bool
    {
        return $this->status === ReportStatus::Pending;
    }

    public function isInProgress(): bool
    {
        return $this->status === ReportStatus::InProgress;
    }

    public function isResolved(): bool
    {
        return $this->status === ReportStatus::Resolved;
    }

    public function isRejected(): bool
    {
        return $this->status === ReportStatus::Rejected;
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['building'])) {
            $building = (string) $filters['building'];
            $query->whereHas('location', function (Builder $q) use ($building) {
                $q->where('building', $building);
            });
        }

        if (! empty($filters['location_id'])) {
            $query->where('location_id', (int) $filters['location_id']);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['priority']) && $filters['priority'] !== 'all') {
            $query->where('priority', (string) $filters['priority']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', (string) $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', (string) $filters['date_to']);
        }

        if (! empty($filters['assigned_to'])) {
            $query->where('assigned_to', (int) $filters['assigned_to']);
        }

        return $query;
    }
}
