<?php

namespace App\Http\Requests\Administrador;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarPrecioRendicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'producto_id' => ['required', 'integer', 'exists:productos_glp,id'],
            'precio' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'desde' => ['required', 'date'],
            'vigencia' => ['required', Rule::in(['INDEFINIDO', 'RANGO'])],
            'hasta' => ['nullable', 'required_if:vigencia,RANGO', 'date', 'after_or_equal:desde'],
            'observacion' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'producto_id.required' => 'Selecciona el producto.',
            'producto_id.exists' => 'El producto no existe.',
            'precio.required' => 'Ingresa el precio de rendición.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio debe ser mayor a 0.',
            'desde.required' => 'Ingresa la fecha desde la que rige el precio.',
            'desde.date' => 'La fecha de inicio no es válida.',
            'vigencia.required' => 'Elige si el precio es indefinido o hasta una fecha.',
            'hasta.required_if' => 'Ingresa la fecha final de vigencia.',
            'hasta.date' => 'La fecha final no es válida.',
            'hasta.after_or_equal' => 'La fecha final no puede ser anterior a la de inicio.',
            'observacion.max' => 'La observación no puede pasar de 200 caracteres.',
        ];
    }
}