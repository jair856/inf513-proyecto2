<?php

namespace App\Http\Requests;

use App\Models\Egreso;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreEgresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Egreso::class);

        return true;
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
