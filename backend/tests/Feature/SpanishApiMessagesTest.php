<?php

use Illuminate\Support\Facades\App;

it('devuelve el mensaje de autenticación en español para la API', function (): void {
    App::setLocale('es');

    $this->getJson('/api/usuarios')
        ->assertUnauthorized()
        ->assertJsonPath('message', 'No has iniciado sesión.');
});
