<?php

namespace App\Http\Requests;

use App\Models\Assignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')],
            'password' => ['required', 'confirmed', Password::min(8)],
            'gift_ideas' => ['required', 'string', 'max:1000'],
            'gift_size' => ['nullable', 'string', 'max:100'],
            'gift_style' => ['nullable', 'string', 'max:255'],
            'gift_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'gift_ideas' => trim((string) $this->input('gift_ideas')),
            'gift_size' => $this->filled('gift_size') ? trim((string) $this->input('gift_size')) : null,
            'gift_style' => $this->filled('gift_style') ? trim((string) $this->input('gift_style')) : null,
            'gift_notes' => $this->filled('gift_notes') ? trim((string) $this->input('gift_notes')) : null,
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (Assignment::query()->exists()) {
                    $validator->errors()->add('email', 'El sorteo ya se realizó y no se aceptan nuevos participantes.');
                }
            },
        ];
    }
}
