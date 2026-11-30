<?php

it('responde 401 JSON a una ruta API sin autenticación y sin Accept', function (): void {
    $this->withoutHeader('Accept')
        ->get('/api/usuarios')
        ->assertUnauthorized()
        ->assertHeader('content-type', 'application/json');
});
