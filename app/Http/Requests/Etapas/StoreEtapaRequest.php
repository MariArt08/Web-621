<?php

namespace App\Http\Requests\Etapas;

use Illuminate\Foundation\Http\FormRequest;

class StoreEtapaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el permiso se valida con el middleware de Spatie en las rutas
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'orden' => ['required', 'integer', 'min:1', 'unique:etapas_productivas,orden'],
            'estado' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la etapa es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'orden.required' => 'El orden de la etapa es obligatorio.',
            'orden.integer' => 'El orden debe ser un número entero.',
            'orden.min' => 'El orden debe ser mayor o igual a 1.',
            'orden.unique' => 'Ya existe una etapa con ese orden.',
            'estado.boolean' => 'El estado debe ser verdadero o falso.',
        ];
    }
}
