<?php

namespace App\Console\Commands;

use App\Models\Docente;
use App\Models\User;
use App\Http\Requests\RegistroDocenteRequest;
use App\Services\AuditoriaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ImportarDocentes extends Command
{
    protected $signature = 'docentes:importar {archivo : Ruta al archivo CSV} {--aplicar : Escribe en la base de datos; sin esta opción solo simula}';

    protected $description = 'Importa docentes desde un CSV. Por defecto solo simula; usa --aplicar para escribir.';

    public function handle(): int
    {
        $ruta = $this->argument('archivo');

        if (! file_exists($ruta)) {
            $this->components->error("El archivo no existe: {$ruta}");

            return 1;
        }

        $contenido = file_get_contents($ruta);
        if ($contenido === false) {
            $this->components->error('No se pudo leer el archivo.');

            return 1;
        }

        // Quitar BOM UTF-8 si existe
        if (substr($contenido, 0, 3) === "\xEF\xBB\xBF") {
            $contenido = substr($contenido, 3);
        }

        if (! mb_check_encoding($contenido, 'UTF-8')) {
            $contenido = mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252');
            $this->components->warn('El archivo no estaba en UTF-8; se convirtió desde Windows-1252.');
        }

        $lineas = explode("\n", $contenido);
        if (count($lineas) < 2) {
            $this->components->error('El archivo CSV está vacío o solo tiene cabecera.');

            return 1;
        }

        $cabeceraRaw = str_getcsv($lineas[0]);
        $separador = $this->detectarSeparador($lineas[0]);
        if ($separador !== null) {
            $cabeceraRaw = str_getcsv($lineas[0], $separador);
        }

        $cabecera = array_map(fn ($c) => strtolower(trim((string) $c)), $cabeceraRaw);

        $columnasEsperadas = ['codigo', 'nombres', 'apellidos', 'ci', 'carrera', 'celular', 'email', 'direccion'];
        $faltantes = array_diff($columnasEsperadas, $cabecera);
        if (! empty($faltantes)) {
            $this->components->error('Cabecera incompleta. Falta la(s) columna(s): ' . implode(', ', $faltantes));

            return 1;
        }

        $indice = array_flip($cabecera);

        $request = new RegistroDocenteRequest();
        $reglas = $request->rules();
        $mensajes = $request->messages();

        $errores = [];
        $filasValidas = [];
        $numeroLinea = 1; // cabecera es línea 1

        $codigosVistos = [];
        $cisVistos = [];
        $emailsVistos = [];

        foreach (array_slice($lineas, 1) as $lineaRaw) {
            $numeroLinea++;
            $linea = trim($lineaRaw);
            if ($linea === '') {
                continue;
            }

            $valoresRaw = str_getcsv($linea, $separador);
            $valores = array_map(fn ($v) => trim((string) $v), $valoresRaw);

            $fila = [];
            foreach ($columnasEsperadas as $columna) {
                $clave = $columna === 'codigo' ? 'codigo_docente' : $columna;
                $fila[$clave] = $valores[$indice[$columna]] ?? '';
            }

            // Normalizar celular: quitar espacios y guiones
            $fila['celular'] = str_replace([' ', '-'], '', $fila['celular']);

            $filaErrores = Validator::make($fila, $reglas, $mensajes)->errors()->all();
            $filaErrores = array_merge($filaErrores, $this->duplicadosEnArchivo($fila, $codigosVistos, $cisVistos, $emailsVistos));

            $codigosVistos[] = $fila['codigo_docente'];
            $cisVistos[] = $fila['ci'];
            $emailsVistos[] = strtolower($fila['email']);

            if (! empty($filaErrores)) {
                $errores[] = [
                    'linea' => $numeroLinea,
                    'motivo' => implode('; ', $filaErrores),
                    'ci' => $fila['ci'],
                    'email' => $fila['email'],
                    'celular' => $fila['celular'],
                ];
                continue;
            }

            $filasValidas[] = $fila;
        }

        $totalLeidas = count($filasValidas) + count($errores);
        $totalValidas = count($filasValidas);
        $totalConError = count($errores);

        $this->line("Filas leídas: {$totalLeidas}");
        $this->line("Filas válidas: {$totalValidas}");
        $this->line("Filas con error: {$totalConError}");

        foreach ($errores as $error) {
            $this->components->error("Línea {$error['linea']}: {$error['motivo']} (CI termina en " . substr($error['ci'], -2) . ")");
        }

        if ($totalConError > 0) {
            $this->components->error('Hubo errores de validación. No se aplicaron cambios.');

            return 1;
        }

        if (! $this->option('aplicar')) {
            $this->components->info('Modo simulación: no se escribió nada en la base de datos. Usa --aplicar para confirmar.');

            return 0;
        }

        DB::transaction(function () use ($filasValidas) {
            foreach ($filasValidas as $fila) {
                $docente = Docente::create([
                    'nombres' => $fila['nombres'],
                    'apellidos' => $fila['apellidos'],
                    'ci' => $fila['ci'],
                    'codigo_docente' => $fila['codigo_docente'],
                    'carrera' => $fila['carrera'],
                    'celular' => $fila['celular'],
                    'direccion' => $fila['direccion'],
                    'email' => $fila['email'],
                    'estado' => 'activo',
                ]);

                $ciPassword = (string) $docente->ci;

                User::create([
                    'name' => "{$docente->nombres} {$docente->apellidos}",
                    'email' => $docente->email,
                    'password' => Hash::make($ciPassword),
                    'ci' => $ciPassword,
                    'cargo' => 'docente_afiliado',
                    'must_change_password' => false,
                    'is_active' => true,
                    'docente_id' => $docente->id,
                ]);
            }
        });

        AuditoriaService::registrar(
            'Importación masiva de docentes',
            "Se importaron {$totalValidas} docente(s) desde CSV"
        );

        $this->components->info("Se importaron {$totalValidas} docente(s) correctamente.");

        return 0;
    }

    private function detectarSeparador(string $primeraLinea): ?string
    {
        $coma = substr_count($primeraLinea, ',');
        $puntoycoma = substr_count($primeraLinea, ';');

        return $puntoycoma > $coma ? ';' : ',';
    }

    private function duplicadosEnArchivo(array $fila, array $codigosVistos, array $cisVistos, array $emailsVistos): array
    {
        $errores = [];
        if (in_array($fila['codigo_docente'], $codigosVistos, true)) {
            $errores[] = 'El número de registro ya aparece en otra fila de este archivo.';
        }
        if (in_array($fila['ci'], $cisVistos, true)) {
            $errores[] = 'El CI ya aparece en otra fila de este archivo.';
        }
        if (in_array(strtolower($fila['email']), $emailsVistos, true)) {
            $errores[] = 'El correo ya aparece en otra fila de este archivo.';
        }

        return $errores;
    }
}
