<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportRating extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'rating',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function rater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
