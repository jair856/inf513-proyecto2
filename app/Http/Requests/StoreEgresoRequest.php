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
            'fecha' => 'required|date|after_or_equal:2020-01-01|before_or_equal:today',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0.01',
            'beneficiario' => 'required|string|max:150',
            'comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // NOSONAR: Límite intencional de 10 MB para comprobantes
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.after_or_equal' => 'La fecha no puede ser anterior al 1 de enero de 2020.',
            'fecha.before_or_equal' => 'La fecha no puede ser futura.',
            'comprobante.max' => 'El archivo pesa más de 10 MB. Elige uno más liviano.',
            'comprobante.uploaded' => 'No se pudo subir el archivo. El máximo es 10 MB.',
        ];
    }
}
