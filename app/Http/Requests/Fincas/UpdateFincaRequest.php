<?php

namespace App\Http\Requests\Fincas;

use App\Models\Finca;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateFincaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'codigo' => [
                'sometimes', 'required', 'string', 'max:50',
                Rule::unique('fincas', 'codigo')->ignore($this->route('id')),
            ],
            'ubicacion' => ['nullable', 'string', 'max:255'],
            'area_total' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'estado' => ['sometimes', 'boolean'],
            'fecha_registro' => ['sometimes', 'required', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty() || ! $this->has('area_total')) {
                return;
            }

            $finca = Finca::find($this->route('id'));
            if (! $finca) {
                return;
            }

            $sumaLotes = (float) $finca->lotes()->sum('area_total');
            if ((float) $this->input('area_total') < $sumaLotes) {
                $v->errors()->add(
                    'area_total',
                    "El área total no puede ser menor que la suma de sus lotes ({$sumaLotes} ha)."
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Ya existe una finca con ese código.',
            'area_total.gt' => 'El área total debe ser mayor que 0.',
        ];
    }
}
