<?php

namespace App\Http\Requests;

use App\Models\Documento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreDocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', [Documento::class, $this->input('tipo')]);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:200',
            'tipo' => 'required|in:acta,resolucion,balance,otro',
            'fecha' => 'required|date|after_or_equal:2020-01-01|before_or_equal:today',
            'gestion' => 'required|integer|min:2020|max:2050',
            'etiquetas' => 'nullable|string|max:255',
            'archivo' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,odt,ods,odp,txt,csv,rtf|max:20480', // NOSONAR: Límite intencional de 20 MB para documentos institucionales
            'es_reservado' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.after_or_equal' => 'La fecha no puede ser anterior al 1 de enero de 2020.',
            'fecha.before_or_equal' => 'La fecha no puede ser futura.',
            'archivo.mimes' => 'El archivo debe ser un documento en formato PDF, Word (DOC, DOCX), Excel (XLS, XLSX), PowerPoint o texto.',
            'archivo.max' => 'El archivo pesa más de 20 MB. Elige uno más liviano.',
            'archivo.uploaded' => 'No se pudo subir el archivo. El máximo es 20 MB.',
        ];
    }
}
