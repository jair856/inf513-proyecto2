<?php

namespace App\Http\Requests;

use App\Models\Aviso;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreAvisoRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Aviso::class);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tipo' => 'required|in:comunicado,convocatoria,actividad,aviso',
            'titulo' => 'required|string|max:200',
            'contenido' => 'required|string',
            'fecha_evento' => 'nullable|required_if:tipo,convocatoria,actividad|date|after_or_equal:2020-01-01',
            'hora_evento' => 'nullable|string|max:30',
            'lugar_evento' => 'nullable|string|max:150',
            'orden_del_dia' => 'nullable|required_if:tipo,convocatoria|string',
            'guardar_como_borrador' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_evento.after_or_equal' => 'La fecha no puede ser anterior al 1 de enero de 2020.',
        ];
    }
}
