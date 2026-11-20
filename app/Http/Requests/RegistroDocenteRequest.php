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
            'nombres' => ['required', 'string', 'max:100', "regex:/^\pL[\pL'’-]+(\s+\pL[\pL'’-]+)*$/u"],
            'apellidos' => ['required', 'string', 'max:100', "regex:/^\pL[\pL'’-]+(\s+\pL[\pL'’-]+)*$/u"],
            'ci' => 'required|string|max:25|unique:docentes,ci',
            'codigo_docente' => [
                'required',
                'string',
                'regex:/^\d{5}$/',
                'unique:docentes,codigo_docente',
            ],
            'carrera' => 'required|string|max:150',
            'celular' => ['required', 'digits_between:8,15'],
            'direccion' => 'required|string|max:255',
            'email' => ['required', 'email:rfc,filter', 'max:150', 'unique:docentes,email', 'unique:users,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.regex' => 'El campo nombres debe tener solo letras, con al menos 2 letras por palabra.',
            'apellidos.regex' => 'El campo apellidos debe tener solo letras, con al menos 2 letras por palabra.',
            'codigo_docente.regex' => 'El número de registro debe contener exactamente 5 dígitos numéricos (ej. 10024).',
            'codigo_docente.unique' => 'Este número de registro ya está asignado a otro docente.',
            'celular.digits_between' => 'El celular debe tener solo números, entre 8 y 15 dígitos.',
            'email.email' => 'Escribe un correo completo, por ejemplo nombre@dominio.com.',
        ];
    }
}
