<?php

declare(strict_types=1);

function escaparHtml(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function valorFormulario(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? $valor : '';
}

function tokenFormulario(): string
{
    return $_SESSION['proyectos_csrf'] ??= bin2hex(random_bytes(32));
}

function campoFormulario(): string
{
    return '<input type="hidden" name="csrf" value="' . escaparHtml(tokenFormulario()) . '">';
}

function validarFormulario(): void
{
    $token = $_SESSION['proyectos_csrf'] ?? null;
    if (!is_string($token) || !hash_equals($token, valorFormulario('csrf'))) {
        http_response_code(403);
        exit('El formulario venció. Vuelve a abrir la página.');
    }
}

function nombreValido(string $nombre): bool
{
    return preg_match('/\A[^\p{Cc}]{1,255}\z/u', $nombre) === 1;
}

function claveValida(string $clave): bool
{
    return $clave !== '' && strlen($clave) <= 72 && !str_contains($clave, "\0");
}
