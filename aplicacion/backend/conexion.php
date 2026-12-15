<?php

declare(strict_types=1);

function conectarBaseDeDatos(): PDO
{
    $host = getenv('DB_HOST');
    $base = getenv('DB_NAME');
    $usuario = getenv('DB_USER');
    $clave = getenv('DB_PASS');
    $puerto = filter_var(getenv('DB_PORT') ?: '3306', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ]);

    if (!$host || !$base || !$usuario || $clave === false || $puerto === false) {
        throw new RuntimeException(
            'Configura DB_HOST, DB_NAME, DB_USER, DB_PASS y, si corresponde, DB_PORT.'
        );
    }

    return new PDO(
        "mysql:host={$host};port={$puerto};dbname={$base};charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
