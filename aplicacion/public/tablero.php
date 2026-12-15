<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/conexion.php';
require_once __DIR__ . '/../backend/formularios.php';
require_once __DIR__ . '/../backend/tareas.php';

session_start();
header('Cache-Control: no-store');
$usuario = filter_var($_SESSION['usuario_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($usuario === false) {
    header('Location: /', true, 303);
    exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Proyecto no disponible.');
}
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

$ruta = '/tablero.php?id=' . $id;
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($esPost) {
    validarFormulario();
}
$pdo = conectarBaseDeDatos();
$error = '';
try {
    if ($esPost) {
        $pdo->beginTransaction();
    }
    $proyecto = abrirProyecto($pdo, $usuario, $id, $esPost);
    if ($proyecto === null) {
        if ($esPost) {
            $pdo->rollBack();
        }
        http_response_code(404);
        exit('Proyecto no disponible.');
    }
    $tareas = leerTareas($proyecto['tareas']);
    if ($esPost) {
        $accion = valorFormulario('accion');
        $nombre = trim(valorFormulario('nombre'));
        $estado = valorFormulario('estado');
        $notas = valorFormulario('notas');
        if ($accion !== 'borrar' && (!nombreValido($nombre) || !isset(COLUMNAS[$estado]) || strlen($notas) > 8000)) {
            throw new InvalidArgumentException('Revisa el título, el estado y las notas.');
        }

        switch ($accion) {
            case 'proyecto':
                $proyecto['titulo'] = $nombre;
                $proyecto['estado'] = $estado;
                break;
            case 'agregar':
                $tareas[] = ['id' => bin2hex(random_bytes(16)), 'nombre' => $nombre, 'notas' => $notas, 'estado' => $estado];
                break;
            case 'editar':
            case 'borrar':
                $identificador = valorFormulario('tarea_id');
                $posicion = array_search($identificador, array_map('strval', array_column($tareas, 'id')), true);
                if ($posicion === false || $identificador === '') {
                    throw new InvalidArgumentException('La tarea ya no está disponible.');
                }
                if ($accion === 'borrar') {
                    array_splice($tareas, $posicion, 1);
                } else {
                    $tareas[$posicion]['nombre'] = $nombre;
                    $tareas[$posicion]['notas'] = $notas;
                    $tareas[$posicion]['estado'] = $estado;
                }
                break;
            default:
                throw new InvalidArgumentException('Acción inválida.');
        }
        guardarTablero($pdo, $usuario, $id, $proyecto, $tareas);
        $pdo->commit();
        header('Location: ' . $ruta, true, 303);
        exit;
    }
} catch (InvalidArgumentException $excepcion) {
    $pdo->rollBack();
    http_response_code(400);
    $error = $excepcion->getMessage();
} catch (Throwable $excepcion) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($excepcion->getMessage());
    http_response_code(500);
    exit('No se pudo cargar o guardar el tablero.');
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escaparHtml($proyecto['titulo']) ?> · Tablero Kanban</title>
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body class="pagina-tablero">
<header class="Recuadro_negro_superior">
    <span class="marca"><span class="marca-icono" aria-hidden="true"><i></i><i></i><i></i></span>Tablero Kanban</span>
    <a class="enlace_superior" href="/proyectos.php">← Volver a proyectos</a>
</header>
<main class="pagina tablero-contenido">
    <div class="encabezado-pagina">
        <p class="sobretitulo">Tablero del proyecto</p>
        <h1><?= escaparHtml($proyecto['titulo']) ?></h1>
        <p>Organiza tus tareas por estado y actualiza su progreso.</p>
    </div>
    <?php if ($error !== ''): ?><p role="alert"><?= escaparHtml($error) ?></p><?php endif; ?>
    <form class="panel formulario-proyecto formulario-ajustes" method="post">
        <h2 class="titulo-seccion">Datos del proyecto</h2>
        <?= campoFormulario() ?>
        <input type="hidden" name="accion" value="proyecto">
        <label>Título <input name="nombre" required maxlength="255" value="<?= escaparHtml($proyecto['titulo']) ?>"></label>
        <label>Estado del proyecto
            <select name="estado">
                <?php foreach (COLUMNAS as $estado => $etiqueta): ?>
                    <option value="<?= $estado ?>" <?= $proyecto['estado'] === $estado ? 'selected' : '' ?>><?= $etiqueta ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Guardar proyecto</button>
    </form>
    <h2 class="titulo-listado">Tareas del proyecto</h2>
    <div class="tablero-columnas">
        <?php foreach (COLUMNAS as $estado => $etiqueta): ?>
            <section class="tablero-columna" data-estado="<?= $estado ?>">
                <div class="columna-encabezado">
                    <h3><span class="indicador-estado" aria-hidden="true"></span><?= $etiqueta ?></h3>
                    <span class="contador-tareas" aria-label="Cantidad de tareas"><?= count(array_filter($tareas, static fn($tarea) => $tarea['estado'] === $estado)) ?></span>
                </div>
                <?php foreach ($tareas as $tarea): ?>
                    <?php if ($tarea['estado'] !== $estado) continue; ?>
                    <article class="tablero-tarea">
                        <form method="post">
                            <?= campoFormulario() ?>
                            <input type="hidden" name="tarea_id" value="<?= escaparHtml((string) $tarea['id']) ?>">
                            <label>Título <input name="nombre" required maxlength="255" value="<?= escaparHtml($tarea['nombre']) ?>"></label>
                            <label>Notas <textarea name="notas" maxlength="2000"><?= escaparHtml($tarea['notas'] ?? '') ?></textarea></label>
                            <label>Columna
                                <select name="estado">
                                    <?php foreach (COLUMNAS as $destino => $texto): ?>
                                        <option value="<?= $destino ?>" <?= $destino === $estado ? 'selected' : '' ?>><?= $texto ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <div class="acciones-tarea">
                                <button name="accion" value="editar">Guardar tarea</button>
                                <button class="boton_borrar" name="accion" value="borrar" formnovalidate>Borrar tarea</button>
                            </div>
                        </form>
                    </article>
                <?php endforeach; ?>
                <form method="post" class="tablero-tarea tarea-nueva">
                    <h4>+ Nueva tarea</h4>
                    <?= campoFormulario() ?>
                    <input type="hidden" name="estado" value="<?= $estado ?>">
                    <label>Título <input name="nombre" required maxlength="255" placeholder="Nombre de la tarea"></label>
                    <label>Notas <textarea name="notas" maxlength="2000" placeholder="Detalles opcionales"></textarea></label>
                    <button name="accion" value="agregar">Añadir tarea</button>
                </form>
            </section>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
