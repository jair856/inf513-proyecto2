<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class AtenderMensajeBuzonRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('atender', $this->route('mensajeBuzon'));

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'estado' => 'required|in:en_proceso,resuelto',
            'respuesta' => 'required|string|min:5|max:1000',
            'fecha_estimada' => 'nullable|date|after_or_equal:today',
        ];
    }
}
