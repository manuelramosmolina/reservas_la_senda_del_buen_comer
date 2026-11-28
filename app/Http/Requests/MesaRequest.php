<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validación para crear y editar mesas. */
class MesaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => strtoupper(trim((string) $this->input('nombre'))),
        ]);
    }

    public function rules(): array
    {
        // Al editar, el nombre puede ser el mismo que ya tenía la mesa
        $mesa = $this->route('mesa');

        return [
            'nombre' => ['required', 'string', 'max:20', Rule::unique('mesas', 'nombre')->ignore($mesa?->id)],
            'zona' => ['required', Rule::in(config('restaurante.zonas'))],
            'capacidad' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Pon un nombre a la mesa (por ejemplo, T-5).',
            'nombre.max' => 'El nombre no puede superar los 20 caracteres.',
            'nombre.unique' => 'Ya existe una mesa con ese nombre.',
            'zona.required' => 'Elige la zona.',
            'zona.in' => 'La zona no es válida.',
            'capacidad.required' => 'Indica la capacidad.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad mínima es 1.',
            'capacidad.max' => 'La capacidad máxima es 20.',
        ];
    }
}
