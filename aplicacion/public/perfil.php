<?php
// conexión base de datos
require_once __DIR__ . '/../backend/conexion.php';
require_once __DIR__ . '/../backend/formularios.php';
session_start();
header('Cache-Control: no-store');

// si no inició sesión, va a index
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

// guardar id de sesión
$usuario_id = $_SESSION['usuario_id'];
$pdo = conectarBaseDeDatos();

// avisos
$mensaje_ok = "";
$mensaje_error = "";

// revisión si el usuario presionó un botón o envíos a POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarFormulario();
    $accion = valorFormulario('accion');

    // A: Cambiar nombre
    if ($accion === 'cambiar_nombre') {
        $nuevo_nombre = trim(valorFormulario('nombre'));

        if (nombreValido($nuevo_nombre)) {
            // revisar si otro usuario ya tiene ese nombre
            $consulta = $pdo->prepare("SELECT ID FROM usuarios WHERE Nombre = ? AND ID != ?");
            $consulta->execute([$nuevo_nombre, $usuario_id]);

            if ($consulta->fetch()) {
                $mensaje_error = "Ese nombre de usuario ya está ocupado.";
            } else {
                // actualizar nombre en tabla y sesión
                $actualizar = $pdo->prepare("UPDATE usuarios SET Nombre = ? WHERE ID = ?");
                $actualizar->execute([$nuevo_nombre, $usuario_id]);
                $_SESSION['usuario_nombre'] = $nuevo_nombre;

                $mensaje_ok = "Nombre actualizado correctamente.";
            }
        }
    }

    // B: Cambiar contraseña
    if ($accion === 'cambiar_password') {
        $clave_actual = valorFormulario('password_actual');
        $clave_nueva = valorFormulario('password_nueva');

        // buscar clave encriptada actual
        $consulta = $pdo->prepare("SELECT Clave_hash FROM usuarios WHERE ID = ?");
        $consulta->execute([$usuario_id]);
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        // comparar clave actual con la de la database
        if ($usuario && claveValida($clave_nueva) && password_verify($clave_actual, $usuario['Clave_hash'])) {
            // encriptar nueva clave y guardar
            $clave_encriptada = password_hash($clave_nueva, PASSWORD_DEFAULT);
            $actualizar = $pdo->prepare("UPDATE usuarios SET Clave_hash = ? WHERE ID = ?");
            $actualizar->execute([$clave_encriptada, $usuario_id]);

            $mensaje_ok = "Contraseña actualizada correctamente.";
        } else {
            $mensaje_error = "La contraseña actual es incorrecta o la nueva clave no es válida.";
        }
    }

    // C: Borrar cuenta
    if ($accion === 'borrar_cuenta') {
        // eliminar usuario de la tabla
        $eliminar = $pdo->prepare("DELETE FROM usuarios WHERE ID = ?");
        $eliminar->execute([$usuario_id]);

        // cerrar sesión y enviar a index
        $_SESSION = [];
        session_destroy();
        header("Location: index.php");
        exit;
    }
}

// buscar nombre actual para mostrarlo en pantalla
$consulta = $pdo->prepare("SELECT Nombre FROM usuarios WHERE ID = ?");
$consulta->execute([$usuario_id]);
$datos_usuario = $consulta->fetch(PDO::FETCH_ASSOC);
if (!$datos_usuario) {
    $_SESSION = [];
    session_destroy();
    header("Location: /", true, 303);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tablero Kanban - Editar Perfil</title>
    <!--  hoja de estilos -->
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body class="pagina-perfil">

    <!-- barra superior -->
    <header class="Recuadro_negro_superior">
        <div class="Izquierda">
            <span class="marca"><span class="marca-icono" aria-hidden="true"><i></i><i></i><i></i></span>Tablero Kanban</span>
            <a href="proyectos.php" class="enlace_superior">← Volver a proyectos</a>
        </div>
        <div class="Derecha">
            <span class="usuario-actual"><?= escaparHtml($datos_usuario['Nombre']) ?></span>
            <form action="/cerrar_sesion.php" method="post">
                <?= campoFormulario() ?>
                <button type="submit">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <!-- contenedor principal -->
    <main class="pagina pagina-ajustes">
        <div class="encabezado-pagina">
            <p class="sobretitulo">Mi cuenta</p>
            <h1>Editar perfil</h1>
            <p>Administra tus datos personales y la configuración de tu cuenta.</p>
        </div>
        <div class="contenedor_formularios">
            <div class="tarjeta_formulario tarjeta_ancha">
                <h2 class="titulo_formulario">Información de la cuenta</h2>

                <!-- mensajes de aviso -->
                <?php if ($mensaje_ok !== ""): ?>
                    <div class="mensaje_aviso mensaje_exito"><?= $mensaje_ok ?></div>
                <?php endif; ?>

                <?php if ($mensaje_error !== ""): ?>
                    <div class="mensaje_aviso mensaje_error"><?= $mensaje_error ?></div>
                <?php endif; ?>
                <!-- cambiar nombre -->
                <form method="POST">
                    <?= campoFormulario() ?>
                    <input type="hidden" name="accion" value="cambiar_nombre">

                    <label class="etiqueta_campo" for="perfil-nombre">Nombre de usuario:</label>
                    <input id="perfil-nombre" autocomplete="username" class="campo_texto" type="text" name="nombre" value="<?= escaparHtml($datos_usuario['Nombre']) ?>" required>

                    <button type="submit" class="boton_guardar">Guardar Nombre</button>
                </form>
                <hr class="linea_divisoria">
                <!-- cambiar contraseña  -->
                <h2 class="titulo-seccion">Seguridad</h2>
                <form method="POST">
                    <?= campoFormulario() ?>
                    <input type="hidden" name="accion" value="cambiar_password">
                    <label class="etiqueta_campo" for="perfil-actual">Contraseña actual:</label>
                    <input id="perfil-actual" autocomplete="current-password" class="campo_texto" type="password" name="password_actual" required>
                    <label class="etiqueta_campo" for="perfil-nueva">Nueva contraseña:</label>
                    <input id="perfil-nueva" autocomplete="new-password" class="campo_texto" type="password" name="password_nueva" required>
                    <button type="submit" class="boton_guardar">Actualizar Contraseña</button>
                </form>
                <hr class="linea_divisoria">
                <!-- borrar cuenta  -->
                <h2 class="titulo-seccion titulo-peligro">Eliminar cuenta</h2>
                <p class="texto-secundario">Esta acción elimina tu cuenta y todos tus proyectos de forma permanente.</p>
                <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar tu cuenta y todos tus proyectos?');">
                    <?= campoFormulario() ?>
                    <input type="hidden" name="accion" value="borrar_cuenta">
                    <button type="submit" class="boton_borrar">Borrar Cuenta Definitivamente</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
