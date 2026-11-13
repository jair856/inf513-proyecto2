<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'nullable|string',
            'cargo' => 'nullable|string',
            'numero_registro' => 'nullable|string',
            'registro' => 'nullable|string',
            'password' => 'required|string',
            'modo_acceso' => 'nullable|string',
        ];
    }
}
