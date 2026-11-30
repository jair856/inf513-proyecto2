<?php

namespace App\Http\Requests;

use App\Models\MensajeBuzon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreMensajeBuzonRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', MensajeBuzon::class);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tipo' => 'required|in:sugerencia,reclamo,felicitacion',
            'asunto' => 'required|string|max:150',
            'mensaje' => 'required|string|min:10|max:2000',
        ];
    }
}
