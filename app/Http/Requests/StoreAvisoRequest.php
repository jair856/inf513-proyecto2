<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAvisoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->isSecretarioGeneral() ?? false;
    }

    public function rules(): array
    {
        return [
            'tipo' => 'required|in:comunicado,convocatoria,actividad,aviso',
            'titulo' => 'required|string|max:200',
            'contenido' => 'required|string',
            'fecha_evento' => 'nullable|required_if:tipo,convocatoria,actividad|date',
            'hora_evento' => 'nullable|string|max:30',
            'lugar_evento' => 'nullable|string|max:150',
            'orden_del_dia' => 'nullable|required_if:tipo,convocatoria|string',
            'guardar_como_borrador' => 'nullable|boolean',
        ];
    }
}
