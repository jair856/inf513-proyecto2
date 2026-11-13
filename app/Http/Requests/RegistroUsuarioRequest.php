<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isPresidente();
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
