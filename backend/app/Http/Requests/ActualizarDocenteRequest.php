<?php

namespace App\Http\Requests;

use App\Models\Docente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ActualizarDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $docente = $this->route('docente');
        Gate::authorize('update', $docente);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Docente|int $docente */
        $docente = $this->route('docente');
        $docenteId = $docente instanceof Docente ? $docente->id : (int) $docente;
        $userId = $docente instanceof Docente && $docente->user ? $docente->user->id : null;

        return [
            'nombres' => ['required', 'string', 'max:100', "regex:/^\pL[\pL'’-]+(\s+\pL[\pL'’-]+)*$/u"],
            'apellidos' => ['required', 'string', 'max:100', "regex:/^\pL[\pL'’-]+(\s+\pL[\pL'’-]+)*$/u"],
            'ci' => [
                'nullable',
                'string',
                'max:25',
                Rule::unique('docentes', 'ci')->ignore($docenteId),
            ],
            'codigo_docente' => [
                'required',
                'string',
                'regex:/^\d{3,4}$/',
                Rule::unique('docentes', 'codigo_docente')->ignore($docenteId),
            ],
            'carrera' => 'nullable|string|max:150',
            'celular' => ['nullable', 'digits_between:8,15'],
            'direccion' => 'nullable|string|max:255',
            'email' => [
                'nullable',
                'email:rfc,filter',
                'max:150',
                Rule::unique('docentes', 'email')->ignore($docenteId),
                Rule::unique('users', 'email')->ignore($userId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.regex' => 'El campo nombres debe tener solo letras, con al menos 2 letras por palabra.',
            'apellidos.regex' => 'El campo apellidos debe tener solo letras, con al menos 2 letras por palabra.',
            'codigo_docente.regex' => 'El número de registro debe tener entre 3 y 4 dígitos numéricos (ej. 8590).',
            'codigo_docente.unique' => 'Este número de registro ya está asignado a otro docente.',
            'ci.unique' => 'Esta cédula de identidad ya está asignada a otro docente.',
            'celular.digits_between' => 'El celular debe tener solo números, entre 8 y 15 dígitos.',
            'email.email' => 'Escribe un correo completo, por ejemplo nombre@dominio.com.',
            'email.unique' => 'Este correo electrónico ya está registrado en el sistema.',
        ];
    }
}
