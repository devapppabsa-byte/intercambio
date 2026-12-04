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

    public function messages(): array
    {
        return [
            'name.required' => 'Necesitamos tu nombre para el sorteo.',
            'name.string' => 'Escribe tu nombre con letras.',
            'name.max' => 'El nombre es demasiado largo.',
            'email.required' => 'Escribe tu correo para poder entrar.',
            'email.email' => 'Ese correo no parece válido.',
            'email.max' => 'El correo es demasiado largo.',
            'email.unique' => 'Ese correo ya está apuntado.',
            'password.required' => 'Elige una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'gift_ideas.required' => 'Cuéntanos al menos una idea de regalo.',
            'gift_ideas.string' => 'Escribe tus ideas con palabras.',
            'gift_ideas.max' => 'La idea es demasiado larga; resúmela un poco.',
            'gift_size.string' => 'Revisa la talla o las medidas.',
            'gift_size.max' => 'La talla es demasiado larga.',
            'gift_style.string' => 'Revisa los colores o estilos.',
            'gift_style.max' => 'El estilo es demasiado largo.',
            'gift_notes.string' => 'Revisa la nota.',
            'gift_notes.max' => 'La nota es demasiado larga; resúmela un poco.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'gift_ideas' => 'ideas de regalo',
            'gift_size' => 'talla o medidas',
            'gift_style' => 'colores o estilos',
            'gift_notes' => 'nota',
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
                    $validator->errors()->add('email', 'El sorteo ya está hecho; ya no se puede apuntar nadie más.');
                }
            },
        ];
    }
}
