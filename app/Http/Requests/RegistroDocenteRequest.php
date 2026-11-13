<?php

namespace App\Http\Requests;

use App\Models\Docente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class RegistroDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Docente::class);

        return true;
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
