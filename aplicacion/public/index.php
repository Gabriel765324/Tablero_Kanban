<?php
// conexión base de datos
require_once __DIR__ . '/../backend/conexion.php';
require_once __DIR__ . '/../backend/formularios.php';
session_start();
header('Cache-Control: no-store');

// si ya inicio sesión, va a proyectos
if (isset($_SESSION['usuario_id'])) {
    header("Location: proyectos.php");
    exit;
}
// avisos
$mensaje_ok = "";
$mensaje_error = "";
// revisión si el usuario presionó un botón o envios a POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarFormulario();
    $accion = valorFormulario('accion');
    $pdo = conectarBaseDeDatos();
    // A: Iniciar sesión
    if ($accion === 'login') {
        $nombre = trim(valorFormulario('nombre'));
        $clave = valorFormulario('password');
        // Buscar en la tabla 'usuarios'
        $consulta = $pdo->prepare("SELECT ID, Nombre, Clave_hash FROM usuarios WHERE Nombre = ?");
        $consulta->execute([$nombre]);
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
        // Comparar con la clave de la database
        if ($usuario && password_verify($clave, $usuario['Clave_hash'])) {
            // Guardar datos de sesión para las demás pag
            session_regenerate_id(true);
            unset($_SESSION['proyectos_csrf']);
            $_SESSION['usuario_id'] = (int) $usuario['ID'];
            $_SESSION['usuario_nombre'] = $usuario['Nombre'];

            // enviar a proyectos
            header("Location: proyectos.php");
            exit;
        } else {
            $mensaje_error = "Usuario o contraseña incorrectos.";
        }
    }
    // B: Crear cuenta
    if ($accion === 'registro') {
        $nombre = trim(valorFormulario('nombre'));
        $clave = valorFormulario('password');
        // Revisar si nombre esta disponible
        $consulta = $pdo->prepare("SELECT ID FROM usuarios WHERE Nombre = ?");
        $consulta->execute([$nombre]);
        if (!nombreValido($nombre) || !claveValida($clave)) {
            $mensaje_error = "Introduce un nombre válido y una contraseña de hasta 72 bytes.";
        } elseif ($consulta->fetch()) {
            $mensaje_error = "Ese nombre de usuario ya existe. Elige otro.";
        } else {
            // Se encripta contraseña antes de guardar
            $clave_encriptada = password_hash($clave, PASSWORD_DEFAULT);
            // Guardar usuario en tabla
            $insertar = $pdo->prepare("INSERT INTO usuarios (Nombre, Clave_hash) VALUES (?, ?)");
            $insertar->execute([$nombre, $clave_encriptada]);
            $mensaje_ok = "Cuenta creada. Ya puedes iniciar sesión.";
        }
    }
    // C: Recuperar contraseña
    if ($accion === 'recuperar') {
        $nombre = trim(valorFormulario('nombre_rec'));
        $nueva_clave = valorFormulario('nueva_password');
        // buscar usuario si existe
        $consulta = $pdo->prepare("SELECT ID FROM usuarios WHERE Nombre = ?");
        $consulta->execute([$nombre]);
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
        if ($usuario && claveValida($nueva_clave)) {
            // encriptar nueva contraseña y guardar en database
            $clave_encriptada = password_hash($nueva_clave, PASSWORD_DEFAULT);
            $actualizar = $pdo->prepare("UPDATE usuarios SET Clave_hash = ? WHERE ID = ?");
            $actualizar->execute([$clave_encriptada, $usuario['ID']]);
            $mensaje_ok = "Contraseña cambiada. Inicia sesión con tu nueva clave.";
        } else {
            $mensaje_error = "No se pudo cambiar la contraseña. Revisa el nombre y la clave.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablero Kanban - Inicio</title>
    <!-- Conectamos tu hoja de estilos -->
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body>
    <!-- barra superior -->
    <header class="Recuadro_negro_superior">
        <div class="Izquierda">
            <strong>Tablero Kanban</strong>
        </div>
    </header>
    <!-- contenedor 3 tarjetas -->
    <div class="contenedor_formularios">
        <!-- mensajes de aviso -->
        <?php if ($mensaje_ok !== ""): ?>
            <div class="mensaje_aviso mensaje_exito"><?= $mensaje_ok ?></div>
        <?php endif; ?>
        <?php if ($mensaje_error !== ""): ?>
            <div class="mensaje_aviso mensaje_error"><?= $mensaje_error ?></div>
        <?php endif; ?>
        <!-- inicio sesión -->
        <div class="tarjeta_formulario">
            <h2 class="titulo_formulario">Iniciar Sesión</h2>
            <form method="POST">
                <?= campoFormulario() ?>
                <input type="hidden" name="accion" value="login">

                <label class="etiqueta_campo">Nombre de usuario:</label>
                <input class="campo_texto" type="text" name="nombre" required>

                <label class="etiqueta_campo">Contraseña:</label>
                <input class="campo_texto" type="password" name="password" required>

                <button type="submit" class="boton_guardar">Entrar</button>
            </form>
        </div>
        <!-- crear cuenta -->
        <div class="tarjeta_formulario">
            <h2 class="titulo_formulario">Crear Cuenta</h2>
            <form method="POST">
                <?= campoFormulario() ?>
                <input type="hidden" name="accion" value="registro">

                <label class="etiqueta_campo">Nombre de usuario:</label>
                <input class="campo_texto" type="text" name="nombre" required>

                <label class="etiqueta_campo">Contraseña:</label>
                <input class="campo_texto" type="password" name="password" required>

                <button type="submit" class="boton_guardar">Registrarse</button>
            </form>
        </div>
        <!-- recuperar contraseña -->
        <div class="tarjeta_formulario">
            <h2 class="titulo_formulario">Recuperar Contraseña</h2>
            <form method="POST">
                <?= campoFormulario() ?>
                <input type="hidden" name="accion" value="recuperar">

                <label class="etiqueta_campo">Tu nombre de usuario:</label>
                <input class="campo_texto" type="text" name="nombre_rec" required>

                <label class="etiqueta_campo">Nueva contraseña:</label>
                <input class="campo_texto" type="password" name="nueva_password" required>

                <button type="submit" class="boton_guardar">Restablecer</button>
            </form>
        </div>
    </div>
</body>
</html>
