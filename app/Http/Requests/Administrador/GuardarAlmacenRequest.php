<?php

namespace App\Http\Requests\Administrador;

use App\Models\Almacen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarAlmacenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $almacen = $this->route('almacen');

        return [
            'codigo' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9A-Za-z-]+$/',
                Rule::unique('almacenes', 'codigo')->ignore($almacen?->id),
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'tipo' => ['required', Rule::in(array_keys(Almacen::todosLosTipos()))],
            'placa' => [
                // La placa solo es obligatoria si el tipo es un camión
                Rule::requiredIf(fn () => array_key_exists((string) $this->input('tipo'), Almacen::TIPOS_CAMION)),
                'nullable',
                'string',
                'max:15',
                'regex:/^[0-9A-Za-z-]+$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'El código del almacén es obligatorio.',
            'codigo.regex' => 'El código solo puede tener letras, números y guiones (ej: 01-01-001).',
            'codigo.unique' => 'Ese código de almacén ya existe.',
            'codigo.max' => 'El código no puede pasar de 20 caracteres.',
            'nombre.required' => 'El nombre del almacén es obligatorio.',
            'tipo.required' => 'Selecciona el tipo de almacén.',
            'tipo.in' => 'El tipo de almacén no es válido.',
            'placa.required' => 'La placa es obligatoria para los camiones.',
            'placa.regex' => 'La placa solo puede tener letras, números y guiones.',
            'placa.max' => 'La placa no puede pasar de 15 caracteres.',
        ];
    }
}