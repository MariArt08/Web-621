<?php

namespace App\Http\Requests\Lotes;

use App\Models\Finca;
use App\Models\Lote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => [
                'required', 'string', 'max:50',
                Rule::unique('lotes', 'codigo')->where('finca_id', $this->route('id')),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'area_total' => ['required', 'numeric', 'gt:0'],
            'estado' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $finca = Finca::find($this->route('id'));
            if (! $finca) {
                return;
            }

            $usada = (float) Lote::where('finca_id', $finca->id)->sum('area_total');
            $nueva = (float) $this->input('area_total');

            if (round($usada + $nueva, 2) > (float) $finca->area_total) {
                $disponible = round((float) $finca->area_total - $usada, 2);
                $v->errors()->add(
                    'area_total',
                    "La suma de áreas de los lotes supera el área total de la finca. Disponible: {$disponible} ha."
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Ya existe un lote con ese código en esta finca.',
            'area_total.gt' => 'El área total debe ser mayor que 0.',
        ];
    }
}
