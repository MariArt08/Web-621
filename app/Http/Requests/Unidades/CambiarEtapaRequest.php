<?php

namespace App\Http\Requests\Unidades;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CambiarEtapaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'etapa_id' => [
                'required', 'integer',
                Rule::exists('etapas_productivas', 'id')->where('estado', true),
            ],
            'observaciones' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'etapa_id.required' => 'La etapa es obligatoria.',
            'etapa_id.integer' => 'La etapa debe ser un número entero.',
            'etapa_id.exists' => 'La etapa indicada no existe o está inactiva.',
        ];
    }
}
