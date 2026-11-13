<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSecretarioGeneral() ?? false;
    }

    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'ci' => 'required|string|max:25|unique:docentes,ci',
            'codigo_docente' => [
                'required',
                'string',
                'regex:/^\d{5}$/',
                'unique:docentes,codigo_docente',
            ],
            'carrera' => 'required|string|max:150',
            'celular' => 'required|string|max:30',
            'direccion' => 'required|string|max:255',
            'email' => 'required|email|max:150|unique:docentes,email|unique:users,email',
        ];
    }

    public function messages(): array
    {
        return [
            'codigo_docente.regex' => 'El número de registro debe contener exactamente 5 dígitos numéricos (ej. 10024).',
            'codigo_docente.unique' => 'Este número de registro ya está asignado a otro docente.',
        ];
    }
}
