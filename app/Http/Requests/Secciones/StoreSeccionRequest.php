<?php

namespace App\Http\Requests\Secciones;

use Illuminate\Foundation\Http\FormRequest;

class StoreSeccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lote_id' => ['required', 'exists:lotes,id'],
            'codigo' => ['required', 'string', 'max:50', 'unique:secciones,codigo'],
            'nombre' => ['required', 'string', 'max:150'],
            'area_total' => ['required', 'numeric', 'gt:0'],
            'estado_utilizacion' => ['nullable', 'string', 'max:50'],
            'fecha_registro' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'lote_id.required' => 'El lote es obligatorio.',
            'lote_id.exists' => 'El lote seleccionado no existe.',
            'codigo.required' => 'El código es obligatorio.',
            'codigo.unique' => 'El código ya está en uso.',
            'nombre.required' => 'El nombre es obligatorio.',
            'area_total.required' => 'El área total es obligatoria.',
            'area_total.gt' => 'El área total debe ser mayor a 0.',
            'fecha_registro.required' => 'La fecha de registro es obligatoria.',
        ];
    }
}
