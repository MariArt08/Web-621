<?php

namespace App\Http\Requests\Unidades;

use App\Models\Seccion;
use App\Models\UnidadProductiva;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUnidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seccion_id' => [
                'required', 'integer',
                Rule::exists('secciones', 'id')->whereNull('deleted_at'),
            ],
            'codigo' => [
                'required', 'string', 'max:50',
                Rule::unique('unidades_productivas', 'codigo')
                    ->where('seccion_id', $this->input('seccion_id'))
                    ->whereNull('deleted_at'),
            ],
            'area_sembrada' => ['required', 'numeric', 'gt:0'],
            'fecha_siembra' => ['required', 'date'],
            'estado' => ['sometimes', 'string', 'max:50'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $seccion = Seccion::with('areas')->find($this->input('seccion_id'));

            if (!$seccion->areas) {
                $validator->errors()->add('seccion_id', 'La sección no tiene distribución de áreas registrada.');
                return;
            }

            $limite = (float) $seccion->areas->area_sembrada;
            $actual = (float) UnidadProductiva::where('seccion_id', $seccion->id)->sum('area_sembrada');
            $suma = round($actual + (float) $this->input('area_sembrada'), 2);

            if ($suma > $limite) {
                $validator->errors()->add(
                    'area_sembrada',
                    "La suma de las unidades productivas ({$suma}) no puede superar el área sembrada de la sección ({$limite})."
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'seccion_id.required' => 'La sección es obligatoria.',
            'seccion_id.exists' => 'La sección indicada no existe.',
            'codigo.required' => 'El código de la unidad es obligatorio.',
            'codigo.unique' => 'Ya existe una unidad con ese código en la sección.',
            'area_sembrada.required' => 'El área sembrada es obligatoria.',
            'area_sembrada.numeric' => 'El área sembrada debe ser un número.',
            'area_sembrada.gt' => 'El área sembrada debe ser mayor a 0.',
            'fecha_siembra.required' => 'La fecha de siembra es obligatoria.',
            'fecha_siembra.date' => 'La fecha de siembra no es válida.',
        ];
    }
}
