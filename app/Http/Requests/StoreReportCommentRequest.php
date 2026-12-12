<?php

namespace App\Http\Requests;

use App\Models\Report;
use App\Models\ReportComment;
use Illuminate\Foundation\Http\FormRequest;

class StoreReportCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Report $report */
        $report = $this->route('report');

        return $this->user()?->can('create', [ReportComment::class, $report]) ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ];
    }
}
