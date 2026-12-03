<?php

namespace App\Http\Requests\Etapas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEtapaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'orden' => [
                'sometimes', 'required', 'integer', 'min:1',
                Rule::unique('etapas_productivas', 'orden')->ignore($this->route('id')),
            ],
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
