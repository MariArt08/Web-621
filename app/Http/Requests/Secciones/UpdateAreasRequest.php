<?php

namespace App\Http\Requests\Secciones;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAreasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'area_sin_preparar' => ['required', 'numeric', 'min:0'],
            'area_preparada' => ['required', 'numeric', 'min:0'],
            'area_sembrada' => ['required', 'numeric', 'min:0'],
            'area_disponible' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $seccion = $this->route('seccion');

            $suma = round(
                (float) $this->area_sin_preparar
                + (float) $this->area_preparada
                + (float) $this->area_sembrada
                + (float) $this->area_disponible,
                2
            );

            if ($seccion && $suma > (float) $seccion->area_total) {
                $validator->errors()->add(
                    'areas',
                    "La suma de las áreas ({$suma}) no puede superar el área total de la sección ({$seccion->area_total})."
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'area_sin_preparar.required' => 'El área sin preparar es obligatoria.',
            'area_preparada.required' => 'El área preparada es obligatoria.',
            'area_sembrada.required' => 'El área sembrada es obligatoria.',
            'area_disponible.required' => 'El área disponible es obligatoria.',
            '*.numeric' => 'El valor debe ser un número.',
            '*.min' => 'Las áreas no pueden ser negativas.',
        ];
    }
}
