<?php

namespace App\Http\Requests\Secciones;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $seccion = $this->route('seccion');
        $seccionId = is_object($seccion) ? $seccion->getKey() : $seccion;

        return [
            'lote_id' => ['sometimes', 'exists:lotes,id'],
            'codigo' => ['sometimes', 'string', 'max:50', Rule::unique('secciones', 'codigo')->ignore($seccionId)],
            'nombre' => ['sometimes', 'string', 'max:150'],
            'area_total' => ['sometimes', 'numeric', 'gt:0'],
            'estado_utilizacion' => ['nullable', 'string', 'max:50'],
            'fecha_registro' => ['sometimes', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'lote_id.exists' => 'El lote seleccionado no existe.',
            'codigo.unique' => 'El código ya está en uso.',
            'area_total.gt' => 'El área total debe ser mayor a 0.',
        ];
    }
}
