<?php

namespace App\Http\Requests\Lotes;

use App\Models\Lote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateLoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $lote = Lote::find($this->route('id'));

        return [
            'codigo' => [
                'sometimes', 'required', 'string', 'max:50',
                Rule::unique('lotes', 'codigo')
                    ->where('finca_id', $lote?->finca_id)
                    ->ignore($this->route('id')),
            ],
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'area_total' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'estado' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty() || ! $this->has('area_total')) {
                return;
            }

            $lote = Lote::with('finca')->find($this->route('id'));
            if (! $lote || ! $lote->finca) {
                return;
            }

            $otros = (float) Lote::where('finca_id', $lote->finca_id)
                ->where('id', '!=', $lote->id)
                ->sum('area_total');
            $nueva = (float) $this->input('area_total');

            if (round($otros + $nueva, 2) > (float) $lote->finca->area_total) {
                $disponible = round((float) $lote->finca->area_total - $otros, 2);
                $v->errors()->add(
                    'area_total',
                    "La suma de áreas de los lotes supera el área total de la finca. Máximo para este lote: {$disponible} ha."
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
