<?php

namespace App\Http\Requests;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('updateStatus', $report) ?? false);
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    ReportStatus::InProgress->value,
                    ReportStatus::Resolved->value,
                    ReportStatus::Rejected->value,
                ]),
            ],
            'status_note' => [
                Rule::requiredIf(fn () => $this->input('status') === ReportStatus::Rejected->value),
                'nullable',
                'string',
                'max:2000',
            ],
            'resolution_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'status_note.required_if' => __('reports.validation.rejection_note_required'),
        ];
    }
}
