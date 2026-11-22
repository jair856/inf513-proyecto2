<?php

use App\Models\Docente;
use App\Models\DocenteEstadoHistorial;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function csvTemp(string $nombre, string $contenido): string
{
    $ruta = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $nombre;
    file_put_contents($ruta, $contenido);

    return $ruta;
}

function csvValido(): string
{
    return "codigo,nombres,apellidos,ci,carrera,celular,email,direccion\n"
        . "10024,Juan,Perez,4589214,Arquitectura,70891234,juan.perez@aupfich.org,Av. Bush\n"
        . "8590,Maria,Gomez,4589215,Ingenieria,70123456,maria.gomez@aupfich.org,Av. Urquijo\n";
}

function crearDocentePrevio(array $atributos = []): Docente
{
    return Docente::create(array_merge([
        'nombres' => 'Carlos',
        'apellidos' => 'Lopez',
        'ci' => '7000001',
        'codigo_docente' => '70001',
        'carrera' => 'Arquitectura',
        'celular' => '70000000',
        'direccion' => 'Av. Central',
        'email' => 'carlos@aupfich.org',
        'estado' => 'activo',
    ], $atributos));
}

it('csv valido sin aplicar no crea registros', function (): void {
    $ruta = csvTemp('importar_valido.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta])
        ->expectsOutputToContain('Filas leídas: 2')
        ->expectsOutputToContain('Filas válidas: 2')
        ->expectsOutputToContain('Filas con error: 0')
        ->expectsOutputToContain('Modo simulación')
        ->assertExitCode(0);

    expect(Docente::where('ci', '4589214')->count())->toBe(0);
    expect(Docente::where('ci', '4589215')->count())->toBe(0);
    expect(User::where('ci', '4589214')->count())->toBe(0);
    expect(User::where('ci', '4589215')->count())->toBe(0);
});

it('csv valido con aplicar crea docentes y cuentas', function (): void {
    $ruta = csvTemp('importar_aplicar.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->expectsOutputToContain('Filas leídas: 2')
        ->expectsOutputToContain('Filas válidas: 2')
        ->expectsOutputToContain('Filas con error: 0')
        ->expectsOutputToContain('Se importaron 2 docente(s) correctamente.')
        ->assertExitCode(0);

    $docente1 = Docente::where('ci', '4589214')->first();
    $docente2 = Docente::where('ci', '4589215')->first();

    expect($docente1)->not->toBeNull();
    expect($docente1->estado)->toBe('activo');
    expect($docente1->codigo_docente)->toBe('10024');
    expect($docente1->carrera)->toBe('Arquitectura');
    expect($docente1->celular)->toBe('70891234');

    $user1 = User::where('ci', '4589214')->first();
    expect($user1)->not->toBeNull();
    expect($user1->cargo)->toBe('docente_afiliado');
    expect($user1->must_change_password)->toBeFalse();
    expect($user1->is_active)->toBeTrue();
    expect($user1->docente_id)->toBe($docente1->id);
    expect(Hash::check('4589214', $user1->password))->toBeTrue();

    $docente2 = Docente::where('ci', '4589215')->first();
    $user2 = User::where('ci', '4589215')->first();
    expect($user2->cargo)->toBe('docente_afiliado');
    expect($user2->must_change_password)->toBeFalse();
    expect(Hash::check('4589215', $user2->password))->toBeTrue();
    expect(DocenteEstadoHistorial::whereIn('docente_id', [$docente1->id, $docente2->id])->count())->toBe(0);
});

it('fila con codigo de 2 digitos no crea nada y menciona la linea', function (): void {
    $contenido = "codigo,nombres,apellidos,ci,carrera,celular,email,direccion\n"
        . "12,Juan,Perez,4589214,Arquitectura,70891234,juan.perez@aupfich.org,Av. Bush\n";
    $ruta = csvTemp('importar_codigo_corto.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->expectsOutputToContain('Filas con error: 1')
        ->expectsOutputToContain('Línea 2')
        ->assertExitCode(1);

    expect(Docente::where('ci', '4589214')->count())->toBe(0);
    expect(User::where('ci', '4589214')->count())->toBe(0);
});

it('ci repetido dentro del archivo se detecta y no crea nada', function (): void {
    $contenido = "codigo,nombres,apellidos,ci,carrera,celular,email,direccion\n"
        . "10024,Juan,Perez,4589214,Arquitectura,70891234,juan.perez@aupfich.org,Av. Bush\n"
        . "8590,Maria,Gomez,4589214,Ingenieria,70123456,maria.gomez@aupfich.org,Av. Urquijo\n";
    $ruta = csvTemp('importar_ci_repetido.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->expectsOutputToContain('Filas con error: 1')
        ->expectsOutputToContain('Línea 3')
        ->assertExitCode(1);

    expect(Docente::count())->toBe(0);
    expect(User::count())->toBe(0);
});

it('separador punto y coma y bom funcionan', function (): void {
    $bom = "\xEF\xBB\xBF";
    $contenido = $bom . "codigo;nombres;apellidos;ci;carrera;celular;email;direccion\n"
        . "10024;Juan;Perez;4589214;Arquitectura;70891234;juan.perez@aupfich.org;Av. Bush\n";
    $ruta = csvTemp('importar_bom_puntoycoma.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->expectsOutputToContain('Filas válidas: 1')
        ->expectsOutputToContain('Filas con error: 0')
        ->assertExitCode(0);

    expect(Docente::where('ci', '4589214')->count())->toBe(1);
});

it('falta columna aborta con mensaje claro', function (): void {
    $contenido = "codigo,nombres,apellidos,ci,carrera,celular,direccion\n"
        . "10024,Juan,Perez,4589214,Arquitectura,70891234,Av. Bush\n";
    $ruta = csvTemp('importar_falta_columna.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta])
        ->expectsOutputToContain('Cabecera incompleta. Falta la(s) columna(s): email')
        ->assertExitCode(1);

    expect(Docente::count())->toBe(0);
});

it('salida no contiene ci completo', function (): void {
    $contenido = "codigo,nombres,apellidos,ci,carrera,celular,email,direccion\n"
        . "12,Juan,Perez,4589214,Arquitectura,70891234,juan.perez@aupfich.org,Av. Bush\n";
    $ruta = csvTemp('importar_no_ci_completo.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->expectsOutputToContain('CI termina en 14')
        ->doesntExpectOutputToContain('4589214')
        ->assertExitCode(1);
});

it('ci que ya existe en la base impide importar', function (): void {
    crearDocentePrevio(['ci' => '4589214']);
    $ruta = csvTemp('importar_ci_existente.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->assertExitCode(1);

    expect(Docente::count())->toBe(1);
    expect(User::count())->toBe(0);
});

it('codigo docente que ya existe en la base impide importar', function (): void {
    crearDocentePrevio(['codigo_docente' => '10024']);
    $ruta = csvTemp('importar_codigo_existente.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->assertExitCode(1);

    expect(Docente::count())->toBe(1);
    expect(User::count())->toBe(0);
});

it('correo que ya existe en docentes impide importar', function (): void {
    crearDocentePrevio(['email' => 'juan.perez@aupfich.org']);
    $ruta = csvTemp('importar_email_docente_existente.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->assertExitCode(1);

    expect(Docente::count())->toBe(1);
    expect(User::count())->toBe(0);
});

it('correo que ya existe en users impide importar', function (): void {
    User::create([
        'name' => 'Cuenta existente',
        'email' => 'juan.perez@aupfich.org',
        'password' => Hash::make('temporal'),
    ]);
    $ruta = csvTemp('importar_email_user_existente.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->assertExitCode(1);

    expect(Docente::count())->toBe(0);
    expect(User::count())->toBe(1);
});

it('correo mal escrito impide importar', function (): void {
    $contenido = str_replace('juan.perez@aupfich.org', 'juan@aupfich', csvValido());
    $ruta = csvTemp('importar_email_invalido.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->assertExitCode(1);

    expect(Docente::count())->toBe(0);
    expect(User::count())->toBe(0);
});

it('codigo repetido dentro del archivo impide importar', function (): void {
    $contenido = "codigo,nombres,apellidos,ci,carrera,celular,email,direccion\n"
        . "10024,Juan,Perez,4589214,Arquitectura,70891234,juan.perez@aupfich.org,Av. Bush\n"
        . "10024,Maria,Gomez,4589215,Ingenieria,70123456,maria.gomez@aupfich.org,Av. Urquijo\n";
    $ruta = csvTemp('importar_codigo_repetido.csv', $contenido);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->assertExitCode(1);

    expect(Docente::count())->toBe(0);
    expect(User::count())->toBe(0);
});

it('archivo en ansi se convierte y crea docentes con tildes y ñ', function (): void {
    $texto = "codigo;nombres;apellidos;ci;carrera;celular;email;direccion\n"
        . "3201;José Luis;Peñaranda Suárez;7200201;Arquitectura;71000001;jose.luis@aupfich.org;Av. Central 123\n"
        . "3202;Ángel;Montaño Rojas;7200202;Ingenieria;71000002;angel.montano@aupfich.org;Av. Bush 456\n";

    $contenidoAnsi = mb_convert_encoding($texto, 'Windows-1252', 'UTF-8');
    $ruta = csvTemp('importar_ansi.csv', $contenidoAnsi);

    $this->artisan('docentes:importar', ['archivo' => $ruta, '--aplicar' => true])
        ->expectsOutputToContain('Windows-1252')
        ->assertExitCode(0);

    expect(Docente::where('ci', '7200201')->first()->nombres)->toBe('José Luis');
    expect(Docente::where('ci', '7200202')->first()->apellidos)->toBe('Montaño Rojas');
});

it('archivo utf-8 no muestra el aviso de conversión', function (): void {
    $ruta = csvTemp('importar_utf8_sin_aviso.csv', csvValido());

    $this->artisan('docentes:importar', ['archivo' => $ruta])
        ->doesntExpectOutputToContain('Windows-1252')
        ->assertExitCode(0);
});
