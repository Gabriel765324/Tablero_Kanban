<?php

declare(strict_types=1);

session_start();
header('Cache-Control: no-store');

$usuarioId = filter_var($_SESSION['usuario_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if ($usuarioId === false) {
    header('Location: /', true, 303);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo !== 'GET' && $metodo !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

$_SESSION['proyectos_csrf'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['proyectos_csrf'];
$error = '';
$proyectos = [];

function fechaProyectoValida(mixed $fecha): bool
{
    return is_string($fecha)
        && preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $fecha) === 1
        && checkdate((int) substr($fecha, 5, 2), (int) substr($fecha, 8, 2), (int) substr($fecha, 0, 4));
}

try {
    if ($metodo === 'POST') {
        $tokenRecibido = $_POST['csrf'] ?? null;
        if (!is_string($tokenRecibido) || !hash_equals($token, $tokenRecibido)) {
            http_response_code(403);
            exit('El formulario venció. Vuelve a abrir la vista de proyectos.');
        }

        $accion = $_POST['accion'] ?? null;
        if (!in_array($accion, ['crear', 'copiar', 'borrar'], true)) {
            throw new InvalidArgumentException('La acción indicada no es válida.');
        }

        $titulo = '';
        if ($accion === 'crear' || $accion === 'copiar') {
            $entrada = $_POST['titulo'] ?? null;
            $titulo = is_string($entrada) ? trim($entrada) : '';
            if (preg_match('/\A[^\p{Cc}]{1,150}\z/u', $titulo) !== 1) {
                throw new InvalidArgumentException('Escribe un título de 1 a 150 caracteres.');
            }
        }

        if ($accion === 'crear') {
            $fechaInicio = $_POST['fecha_inicio'] ?? null;
            $fechaFin = $_POST['fecha_fin'] ?? null;
            if (!fechaProyectoValida($fechaInicio) || !fechaProyectoValida($fechaFin)) {
                throw new InvalidArgumentException('Indica una fecha de inicio y una fecha de fin válidas.');
            }
            if ($fechaFin < $fechaInicio) {
                throw new InvalidArgumentException('La fecha de fin debe ser igual o posterior a la de inicio.');
            }
        }

        $proyectoId = null;
        if ($accion !== 'crear') {
            $proyectoId = filter_var($_POST['proyecto_id'] ?? null, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            if ($proyectoId === false) {
                throw new InvalidArgumentException('El proyecto indicado no es válido.');
            }
        }
    }
} catch (InvalidArgumentException $excepcion) {
    http_response_code(400);
    $error = $excepcion->getMessage();
}

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/proyectos.php';

try {
    if (!function_exists('conectarBaseDeDatos')) {
        throw new RuntimeException('Falta configurar conectarBaseDeDatos().');
    }
    $pdo = conectarBaseDeDatos();
    if ($metodo === 'POST' && $error === '') {
        switch ($accion) {
            case 'crear':
                crearProyecto($pdo, $usuarioId, $titulo, $fechaInicio, $fechaFin);
                break;
            case 'copiar':
                $encontrado = copiarProyecto($pdo, $usuarioId, $proyectoId, $titulo);
                break;
            case 'borrar':
                $encontrado = borrarProyecto($pdo, $usuarioId, $proyectoId);
                break;
        }

        if ($encontrado ?? true) {
            header('Location: /proyectos.php', true, 303);
            exit;
        }

        http_response_code(404);
        $error = 'El proyecto no está disponible.';
    }

    $proyectos = listarProyectos($pdo, $usuarioId);
} catch (RuntimeException $excepcion) {
    error_log($excepcion->getMessage());
    http_response_code(503);
    $error = 'La vista de proyectos no está disponible en este momento.';
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis proyectos · Tablero Kanban</title>
</head>
<body>
<header>
    <h1>Mis proyectos</h1>
    <nav>
        <a href="/perfil.php">Mi perfil</a>
        <form action="/salir.php" method="post">
            <input type="hidden" name="csrf" value="<?= escapar($token) ?>">
            <button type="submit">Cerrar sesión</button>
        </form>
    </nav>
</header>
<main>
    <?php if ($error !== ''): ?>
        <p role="alert"><?= escapar($error) ?></p>
    <?php endif; ?>

    <form action="/proyectos.php" method="post">
        <input type="hidden" name="csrf" value="<?= escapar($token) ?>">
        <input type="hidden" name="accion" value="crear">
        <label>Título del proyecto <input name="titulo" required maxlength="150"></label>
        <label>Fecha de inicio <input type="date" name="fecha_inicio" required min="1000-01-01" max="9999-12-31"></label>
        <label>Fecha de fin <input type="date" name="fecha_fin" required min="1000-01-01" max="9999-12-31"></label>
        <button type="submit">Crear proyecto</button>
    </form>

    <?php if ($proyectos !== []): ?>
        <ul>
            <?php foreach ($proyectos as $proyecto): ?>
                <li>
                    <a href="/proyecto.php?id=<?= (int) $proyecto['id'] ?>"><?= escapar($proyecto['titulo']) ?></a>
                    <details>
                        <summary>Copiar proyecto</summary>
                        <form action="/proyectos.php" method="post">
                            <input type="hidden" name="csrf" value="<?= escapar($token) ?>">
                            <input type="hidden" name="accion" value="copiar">
                            <input type="hidden" name="proyecto_id" value="<?= (int) $proyecto['id'] ?>">
                            <label>Título de la copia <input name="titulo" required maxlength="150"></label>
                            <button type="submit">Crear copia</button>
                        </form>
                    </details>
                    <details>
                        <summary>Borrar proyecto</summary>
                        <form action="/proyectos.php" method="post">
                            <input type="hidden" name="csrf" value="<?= escapar($token) ?>">
                            <input type="hidden" name="accion" value="borrar">
                            <input type="hidden" name="proyecto_id" value="<?= (int) $proyecto['id'] ?>">
                            <button type="submit">Confirmar borrado</button>
                        </form>
                    </details>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($error === ''): ?>
        <p>Todavía no tienes proyectos.</p>
    <?php endif; ?>
</main>
</body>
</html>
