<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Valida el FORMATO de la solicitud de reserva.
 * Las reglas de negocio (días cerrados, horarios, antelación, aforo)
 * las comprueba ReservaService, para tenerlas en un único sitio.
 */
class CrearReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notas' => trim((string) $this->input('notas')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date_format:Y-m-d'],
            'turno' => ['required', Rule::in(['comida', 'cena'])],
            'hora' => ['required', 'date_format:H:i'],
            'comensales' => ['required', 'integer', 'min:1', 'max:'.config('restaurante.max_comensales')],
            'zona' => ['required', Rule::in(config('restaurante.zonas'))],
            'notas' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        $max = config('restaurante.max_comensales');

        return [
            'fecha.required' => 'Elige una fecha.',
            'fecha.date_format' => 'La fecha no es válida.',
            'turno.required' => 'Elige un turno.',
            'turno.in' => 'El turno no es válido.',
            'hora.required' => 'Elige una hora.',
            'hora.date_format' => 'La hora no es válida.',
            'comensales.required' => 'Indica el número de comensales.',
            'comensales.integer' => 'El número de comensales debe ser un número entero.',
            'comensales.min' => 'Debe haber al menos 1 comensal.',
            'comensales.max' => "Como máximo {$max} comensales. Para grupos mayores, llámanos al ".config('restaurante.telefono').'.',
            'zona.required' => 'Elige una zona.',
            'zona.in' => 'La zona no es válida.',
            'notas.max' => 'Las notas no pueden superar los 500 caracteres.',
        ];
    }
}
