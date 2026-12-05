<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'telefono' => preg_replace('/\s+/', '', (string) $this->input('telefono')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'telefono' => ['nullable', 'regex:/^(\+34)?[6789][0-9]{8}$/'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'acepto_privacidad' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Introduce tu nombre.',
            'name.max' => 'El nombre es demasiado largo.',
            'email.required' => 'Introduce tu correo electrónico.',
            'email.email' => 'El correo no tiene un formato válido.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'telefono.regex' => 'Introduce un teléfono español válido (9 dígitos).',
            'password.required' => 'Introduce una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'acepto_privacidad.accepted' => 'Debes aceptar la política de privacidad para crear la cuenta.',
        ];
    }
}
