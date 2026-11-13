<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user || $user->isDocenteAfiliado()) {
            return false;
        }

        return match ($this->input('tipo')) {
            'balance' => $user->isSecretarioHacienda() || $user->isPresidente(),
            'acta', 'resolucion' => $user->isSecretarioGeneral() || $user->isPresidente(),
            default => true,
        };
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
