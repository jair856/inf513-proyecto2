<?php

namespace App\Http\Requests;

use App\Models\Tramite;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreTramiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize($this->route()->getActionMethod(), Tramite::class);

        return true;
    }

    public function rules(): array
    {
        $respaldo = 'nullable|file|mimes:pdf,jpg,png|max:10240';

        if ($this->route()?->getActionMethod() === 'registrarReclamo') {
            return [
                'motivo' => 'required|string|min:10|max:1000',
                'meses_reclamados' => 'required|array|min:1',
                'archivo_respaldo' => $respaldo,
            ];
        }

        return [
            'tipo_certificacion' => 'required|string|max:100',
            'motivo' => 'required|string|min:5|max:500',
            'archivo_respaldo' => $respaldo,
        ];
    }
}
