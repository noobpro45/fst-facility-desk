<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name_id',
        'name_en',
        'slug',
        'icon',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Category $category): void {
            if (blank($category->slug)) {
                $category->slug = Str::slug($category->name_en ?: $category->name_id);
            }
        });
    }

    public function localizedName(?string $locale = null): string
    {
        $resolvedLocale = $locale ?? app()->getLocale();

        return $resolvedLocale === 'en' ? $this->name_en : $this->name_id;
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

        return DB::table('reports')->where('category_id', $this->id)->exists();
    }

    public function reportCount(): int
    {
        if (! Schema::hasTable('reports')) {
            return 0;
        }

        return DB::table('reports')->where('category_id', $this->id)->count();
    }
}
