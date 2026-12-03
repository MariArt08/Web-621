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
            $seccion = $this->route('seccion');
            $suma = $this->area_sin_preparar + $this->area_preparada + $this->area_sembrada + $this->area_disponible;

            if ($seccion && $suma > $seccion->area_total) {
                $validator->errors()->add(
                    'areas',
                    'La suma de las áreas (' . $suma . ') no puede superar el área total de la sección (' . $seccion->area_total . ').'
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
            '*.min' => 'Las áreas no pueden ser negativas.',
        ];
    }
}
