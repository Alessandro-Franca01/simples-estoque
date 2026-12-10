<?php

return [

    // Administrador criado na instalação (php artisan migrate --seed).
    // Defina os valores no .env; a senha é trocada no primeiro acesso.
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'usuario@exemplo.com'),
        'password' => env('ADMIN_PASSWORD', 'senha-exemplo-123'),
    ],

];
