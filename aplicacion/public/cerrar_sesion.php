<?php

declare(strict_types=1);

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

session_start();
$token = $_SESSION['proyectos_csrf'] ?? null;
$tokenRecibido = $_POST['csrf'] ?? null;
if (!is_string($token) || !is_string($tokenRecibido) || !hash_equals($token, $tokenRecibido)) {
    http_response_code(403);
    exit('Vuelve a abrir la vista de proyectos para cerrar sesión.');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'domain' => $cookie['domain'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
    ]);
}
session_destroy();

header('Location: /', true, 303);
exit;
