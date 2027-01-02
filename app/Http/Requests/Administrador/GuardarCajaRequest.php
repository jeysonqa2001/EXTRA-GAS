<?php

namespace App\Http\Requests\Administrador;

use App\Models\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarCajaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $caja = $this->route('caja');

        return [
            'codigo' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9A-Za-z-]+$/',
                Rule::unique('cajas', 'codigo')->ignore($caja?->id),
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'chofer_id' => [
                'required',
                'integer',
                // El usuario elegido debe tener el rol CHOFER
                Rule::exists('usuario_roles', 'usuario_id')->where(function ($consulta) {
                    $consulta->whereIn('rol_id', Rol::where('nombre', 'CHOFER')->pluck('id'));
                }),
            ],
            'almacen_id' => ['nullable', 'integer', 'exists:almacenes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'El código de la caja es obligatorio.',
            'codigo.regex' => 'El código solo puede tener letras, números y guiones (ej: 01-021-001).',
            'codigo.unique' => 'Ese código de caja ya existe.',
            'codigo.max' => 'El código no puede pasar de 20 caracteres.',
            'nombre.required' => 'El nombre de la caja es obligatorio.',
            'chofer_id.required' => 'Selecciona el chofer asignado a la caja.',
            'chofer_id.exists' => 'El usuario seleccionado no tiene el rol CHOFER.',
            'almacen_id.exists' => 'El almacén seleccionado no existe.',
        ];
    }
}