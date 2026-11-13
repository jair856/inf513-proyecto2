<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class RegistroUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', User::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'ci' => 'required_without:docente_id|nullable|string|max:20',
            'cargo' => 'required|in:presidente,secretario_general,secretario_hacienda,docente_afiliado',
            'docente_id' => 'nullable|exists:docentes,id',
        ];
    }
}
