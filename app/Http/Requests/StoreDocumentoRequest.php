<?php

namespace App\Http\Requests;

use App\Models\Documento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreDocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', [Documento::class, $this->input('tipo')]);

        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:200',
            'tipo' => 'required|in:acta,resolucion,balance',
            'fecha' => 'required|date',
            'gestion' => 'required|integer|min:2020|max:2050',
            'etiquetas' => 'nullable|string|max:255',
            'archivo' => 'required|file|mimes:pdf|max:20480',
        ];
    }
}
