<?php

namespace App\Http\Requests\Profile;

use App\Http\Middleware\SetLocale;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique(User::class, 'email')->ignore($this->user()?->id),
            ],
            'identity_number' => ['nullable', 'string', 'max:40'],
            'phone' => ['nullable', 'string', 'max:25'],
            'unit_or_department' => ['nullable', 'string', 'max:120'],
            'preferred_locale' => ['required', 'string', Rule::in(SetLocale::SUPPORTED_LOCALES)],
        ];
    }
}
