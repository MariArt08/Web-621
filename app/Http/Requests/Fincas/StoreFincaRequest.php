<?php

namespace App\Http\Requests\Fincas;

use Illuminate\Foundation\Http\FormRequest;

class StoreFincaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'codigo' => ['required', 'string', 'max:50', 'unique:fincas,codigo'],
            'ubicacion' => ['nullable', 'string', 'max:255'],
            'area_total' => ['required', 'numeric', 'gt:0'],
            'estado' => ['sometimes', 'boolean'],
            'fecha_registro' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Ya existe una finca con ese código.',
            'area_total.gt' => 'El área total debe ser mayor que 0.',
            'area_total.numeric' => 'El área total debe ser un número.',
        ];
    }
}
