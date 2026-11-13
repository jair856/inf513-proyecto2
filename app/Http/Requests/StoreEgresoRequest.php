<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEgresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->isSecretarioHacienda() ?? false;
    }

    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0.01',
            'beneficiario' => 'required|string|max:150',
            'comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }
}
