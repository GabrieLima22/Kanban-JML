<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | Este controle qual driver de hashing será usado. 
    | "bcrypt" é o padrão no Laravel.
    |
    */

    'driver' => 'bcrypt',

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Options
    |--------------------------------------------------------------------------
    |
    | Aqui você pode definir o "cost" (quantidade de rounds) usado pelo bcrypt.
    | O valor padrão 10 é um equilíbrio entre segurança e performance.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Options
    |--------------------------------------------------------------------------
    |
    | Caso use Argon2, pode ajustar memória, tempo e threads aqui.
    |
    */

    'argon' => [
        'memory'  => 65536,
        'threads' => 1,
        'time'    => 4,
    ],

];
