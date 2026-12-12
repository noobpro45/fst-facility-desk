<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('assign', $report) ?? false);
    }

    public function rules(): array
    {
        return [
            'assigned_to' => [
                'required',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', UserRole::Petugas->value)
                    ->where('is_active', true),
            ],
        ];
    }
}
