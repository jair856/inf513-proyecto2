<?php

namespace App\Http\Requests;

use App\Models\Aporte;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class CierreMesRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('cerrarMes', Aporte::class);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mes' => 'required|integer|between:1,12',
            'gestion' => 'required|integer|min:2020|max:2050',
            'monto_docentes' => 'nullable|numeric|min:0',
            'monto_federacion' => 'nullable|numeric|min:0',
            'total_impreso' => 'nullable|numeric|min:0',
        ];
    }
}
