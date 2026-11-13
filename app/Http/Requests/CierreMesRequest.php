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

    public function rules(): array
    {
        return [
            'mes' => 'required|integer|between:1,12',
            'gestion' => 'required|integer|min:2020|max:2050',
            'total_impreso' => 'required|numeric|min:0',
        ];
    }
}
