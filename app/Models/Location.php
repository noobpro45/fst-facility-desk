<?php

namespace App\Models;

use Database\Factories\LocationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Location extends Model
{
    /** @use HasFactory<LocationFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'building',
        'floor',
        'room',
        'latitude',
        'longitude',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function fullLabel(): string
    {
        return "{$this->building} - {$this->floor} - {$this->room}";
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function formattedCoordinates(): ?string
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        return sprintf(
            '%s, %s',
            number_format((float) $this->latitude, 7, '.', ''),
            number_format((float) $this->longitude, 7, '.', '')
        );
    }

    public function googleMapsUrl(): ?string
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        return sprintf(
            'https://www.google.com/maps?q=%s,%s',
            number_format((float) $this->latitude, 7, '.', ''),
            number_format((float) $this->longitude, 7, '.', '')
        );
    }

    public function googleMapsEmbedUrl(int $zoom = 18): ?string
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        return sprintf(
            'https://maps.google.com/maps?q=%s,%s&z=%d&output=embed',
            number_format((float) $this->latitude, 7, '.', ''),
            number_format((float) $this->longitude, 7, '.', ''),
            $zoom
        );
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function isReferencedByReports(): bool
    {
        if (! Schema::hasTable('reports')) {
            return false;
        }

        return DB::table('reports')->where('location_id', $this->id)->exists();
    }

    public function reportCount(): int
    {
        if (! Schema::hasTable('reports')) {
            return 0;
        }

        return DB::table('reports')->where('location_id', $this->id)->count();
    }
}
