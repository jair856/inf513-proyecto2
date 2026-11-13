<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CierreMesRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->isSecretarioHacienda() ?? false;
    }

    public function rules(): array
    {
        return [
            'mes' => 'required|integer|between:1,12',
            'gestion' => 'required|integer|min:2020|max:2050',
            'total_impreso' => 'required|numeric|min:0',
        ];
    }
}
