<?php

namespace App\Http\Requests;

use App\Models\Report;
use App\Models\ReportRating;
use Illuminate\Foundation\Http\FormRequest;

class StoreReportRatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Report $report */
        $report = $this->route('report');

        return $this->user()?->can('create', [ReportRating::class, $report]) ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
