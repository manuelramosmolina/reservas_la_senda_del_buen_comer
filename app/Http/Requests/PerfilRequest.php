<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validación de los datos personales del perfil (mismas reglas que el registro). */
class PerfilRequest extends FormRequest
{
    /** Errores en su propia bolsa, para mostrarlos solo en el formulario de datos. */
    protected $errorBag = 'datos';

    public function authorize(): bool
    {
        return $this->user() !== null;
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
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'telefono' => ['nullable', 'regex:/^(\+34)?[6789][0-9]{8}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Introduce tu nombre.'),
            'name.max' => __('El nombre es demasiado largo.'),
            'email.required' => __('Introduce tu correo electrónico.'),
            'email.email' => __('El correo no tiene un formato válido.'),
            'email.unique' => __('Ya existe otra cuenta con ese correo.'),
            'telefono.regex' => __('Introduce un teléfono español válido (9 dígitos).'),
        ];
    }
}
