<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class RegistroUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', User::class);

        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('codigo_acceso') && is_string($this->input('codigo_acceso'))) {
            $this->merge([
                'codigo_acceso' => mb_strtoupper(trim($this->input('codigo_acceso'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'ci' => 'required_without:docente_id|nullable|string|max:20',
            'cargo' => 'required|in:presidente,secretario_general,secretario_hacienda,docente_afiliado',
            'docente_id' => 'nullable|exists:docentes,id',
            'codigo_acceso' => [
                'nullable',
                'string',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z0-9-]+$/',
                Rule::unique('users', 'codigo_acceso')->where(fn ($query) => $query->where('is_active', true)),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo_acceso.unique' => 'El código de acceso ya está asignado a otra cuenta activa.',
            'codigo_acceso.regex' => 'El código de acceso solo puede contener letras, números y guiones.',
            'codigo_acceso.min' => 'El código de acceso debe tener entre 3 y 20 caracteres.',
            'codigo_acceso.max' => 'El código de acceso debe tener entre 3 y 20 caracteres.',
        ];
    }
}
