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

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:100', "regex:/^\pL[\pL'’-]+(\s+\pL[\pL'’-]+)*$/u"],
            'apellidos' => ['required', 'string', 'max:100', "regex:/^\pL[\pL'’-]+(\s+\pL[\pL'’-]+)*$/u"],
            'ci' => ['nullable', 'string', 'max:25', 'unique:docentes,ci'],
            'codigo_docente' => [
                'required',
                'string',
                'regex:/^\d{3,4}$/',
                'unique:docentes,codigo_docente',
            ],
            'carrera' => 'nullable|string|max:150',
            'celular' => ['nullable', 'digits_between:8,15'],
            'direccion' => 'nullable|string|max:255',
            'email' => ['nullable', 'email:rfc,filter', 'max:150', 'unique:docentes,email', 'unique:users,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.regex' => 'El campo nombres debe tener solo letras, con al menos 2 letras por palabra.',
            'apellidos.regex' => 'El campo apellidos debe tener solo letras, con al menos 2 letras por palabra.',
            'codigo_docente.regex' => 'El número de registro debe tener entre 3 y 4 dígitos numéricos (ej. 8590).',
            'codigo_docente.unique' => 'Este número de registro ya está asignado a otro docente.',
            'celular.digits_between' => 'El celular debe tener solo números, entre 8 y 15 dígitos.',
            'email.email' => 'Escribe un correo completo, por ejemplo nombre@dominio.com.',
        ];
    }
}
