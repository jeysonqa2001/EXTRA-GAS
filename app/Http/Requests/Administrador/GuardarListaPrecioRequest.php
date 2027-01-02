<?php

namespace App\Http\Requests\Administrador;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuardarListaPrecioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $lista = $this->route('lista');

        $reglas = [
            'codigo' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9A-Za-z-]+$/',
                Rule::unique('listas_precios', 'codigo')->ignore($lista?->id),
            ],
            'nombre' => ['required', 'string', 'max:100'],
        ];

        // Cada producto debe traer su precio de contado y de crédito
        foreach (DB::table('productos_glp')->pluck('id') as $productoId) {
            $reglas["precios.{$productoId}.contado"] = ['required', 'numeric', 'min:0', 'max:99999999'];
            $reglas["precios.{$productoId}.credito"] = ['required', 'numeric', 'min:0', 'max:99999999'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'El código de la lista es obligatorio.',
            'codigo.regex' => 'El código solo puede tener letras, números y guiones (ej: LP-001).',
            'codigo.unique' => 'Ese código de lista ya existe.',
            'codigo.max' => 'El código no puede pasar de 20 caracteres.',
            'nombre.required' => 'El nombre de la lista es obligatorio.',
            'precios.*.contado.required' => 'Ingresa el precio de contado.',
            'precios.*.contado.numeric' => 'El precio de contado debe ser un número.',
            'precios.*.contado.min' => 'El precio de contado no puede ser negativo.',
            'precios.*.credito.required' => 'Ingresa el precio de crédito.',
            'precios.*.credito.numeric' => 'El precio de crédito debe ser un número.',
            'precios.*.credito.min' => 'El precio de crédito no puede ser negativo.',
        ];
    }
}