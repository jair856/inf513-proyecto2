<?php

namespace App\Http\Requests;

use App\Models\Egreso;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class EjecutarEgresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('ejecutar', $this->route('egreso'));

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $egreso = $this->route('egreso');
        $montoSolicitado = $egreso instanceof Egreso ? round((float) $egreso->monto, 2) : null;
        $montoReal = $this->input('monto_real');
        $difiere = $montoSolicitado !== null
            && is_numeric($montoReal)
            && round((float) $montoReal, 2) !== $montoSolicitado;

        return [
            'monto_real' => 'required|numeric|min:0.01|max:9999999999',
            'comprobante_ejecucion' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // NOSONAR: Límite intencional de 10 MB para comprobante de ejecución
            'justificativo' => $difiere ? 'required|string|max:1000' : 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'monto_real.required' => 'El monto real es obligatorio.',
            'monto_real.numeric' => 'El monto real debe ser un número.',
            'monto_real.min' => 'El monto real debe ser mayor a cero.',
            'monto_real.max' => 'El monto real es demasiado alto.',
            'comprobante_ejecucion.required' => 'El comprobante de ejecución es obligatorio.',
            'comprobante_ejecucion.file' => 'El comprobante de ejecución debe ser un archivo.',
            'comprobante_ejecucion.mimes' => 'El comprobante de ejecución debe ser PDF, JPG, JPEG o PNG.',
            'comprobante_ejecucion.max' => 'El comprobante de ejecución no debe superar los 10 MB.',
            'comprobante_ejecucion.uploaded' => 'No se pudo subir el archivo. El máximo es 10 MB.',
            'justificativo.required' => 'Explica por qué el monto real es distinto del solicitado.',
            'justificativo.string' => 'El justificativo debe ser texto.',
            'justificativo.max' => 'El justificativo no debe superar los 1000 caracteres.',
        ];
    }
}
