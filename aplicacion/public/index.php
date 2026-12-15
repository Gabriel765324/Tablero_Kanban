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
$usuariosGuardados = [];
$errorUsuarios = '';
try {
    $pdo = $pdo ?? conectarBaseDeDatos();
    $usuariosGuardados = $pdo->query('SELECT ID, Nombre FROM usuarios ORDER BY ID')->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $excepcion) {
    error_log($excepcion->getMessage());
    $errorUsuarios = 'No se pudo cargar la lista de usuarios. Intenta nuevamente más tarde.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tablero Kanban - Inicio</title>
    <!-- Conectamos tu hoja de estilos -->
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body class="pagina-inicio">
    <!-- barra superior -->
    <header class="Recuadro_negro_superior">
        <div class="Izquierda">
            <span class="marca"><span class="marca-icono" aria-hidden="true"><i></i><i></i><i></i></span>Tablero Kanban</span>
        </div>
    </header>
    <!-- contenedor 3 tarjetas -->
    <main class="pagina pagina-acceso">
        <section class="bienvenida-tat panel" aria-labelledby="titulo-tat">
            <div class="bienvenida-tat-texto">
                <p class="sobretitulo">Tu espacio de trabajo</p>
                <h1 id="titulo-tat">TAT <span>FLOW</span></h1>
                <p>Organiza tus proyectos y deja fluir tus ideas. Planifica, gestiona y sigue el progreso de tus tareas en un solo lugar.</p>
                <a class="boton_guardar bienvenida-tat-boton" href="#login-nombre">Iniciar sesión <span aria-hidden="true">→</span></a>
            </div>
            <div class="bienvenida-tat-marca" aria-hidden="true">
                <div class="tat-simbolo">
                    <div class="tat-columna"><span></span><span></span><span></span></div>
                    <div class="tat-columna"><span></span><span></span></div>
                    <div class="tat-columna"><span></span></div>
                </div>
                <span class="tat-logotipo">TAT <span>FLOW</span></span>
            </div>
        </section>
        <div class="contenedor_formularios acceso-formularios">
            <!-- mensajes de aviso -->
            <?php if ($mensaje_ok !== ""): ?>
                <div class="mensaje_aviso mensaje_exito"><?= $mensaje_ok ?></div>
            <?php endif; ?>
            <?php if ($mensaje_error !== ""): ?>
                <div class="mensaje_aviso mensaje_error"><?= $mensaje_error ?></div>
            <?php endif; ?>
            <!-- inicio sesión -->
            <section class="tarjeta_formulario tarjeta-acceso-principal">
                <h2 class="titulo_formulario">Iniciar sesión</h2>
                <p class="texto-secundario">Accede a tu espacio de trabajo.</p>
                <form method="POST">
                    <?= campoFormulario() ?>
                    <input type="hidden" name="accion" value="login">

                    <label class="etiqueta_campo" for="login-nombre">Nombre de usuario:</label>
                    <input id="login-nombre" autocomplete="username" class="campo_texto" type="text" name="nombre" required>

                    <label class="etiqueta_campo" for="login-password">Contraseña:</label>
                    <input id="login-password" autocomplete="current-password" class="campo_texto" type="password" name="password" required>

                    <button type="submit" class="boton_guardar">Entrar</button>
                </form>
            </section>
            <!-- crear cuenta -->
            <section class="tarjeta_formulario">
                <h2 class="titulo_formulario">Crear cuenta</h2>
                <p class="texto-secundario">Empieza a organizar tus proyectos.</p>
                <form method="POST">
                    <?= campoFormulario() ?>
                    <input type="hidden" name="accion" value="registro">

                    <label class="etiqueta_campo" for="registro-nombre">Nombre de usuario:</label>
                    <input id="registro-nombre" autocomplete="username" class="campo_texto" type="text" name="nombre" required>

                    <label class="etiqueta_campo" for="registro-password">Contraseña:</label>
                    <input id="registro-password" autocomplete="new-password" class="campo_texto" type="password" name="password" required>

                    <button type="submit" class="boton_guardar">Registrarse</button>
                </form>
            </section>
            <!-- recuperar contraseña -->
            <section class="tarjeta_formulario">
                <h2 class="titulo_formulario">Recuperar contraseña</h2>
                <p class="texto-secundario">Restablece tu acceso a la cuenta.</p>
                <form method="POST">
                    <?= campoFormulario() ?>
                    <input type="hidden" name="accion" value="recuperar">

                    <label class="etiqueta_campo" for="recuperar-nombre">Tu nombre de usuario:</label>
                    <input id="recuperar-nombre" autocomplete="username" class="campo_texto" type="text" name="nombre_rec" required>

                    <label class="etiqueta_campo" for="recuperar-password">Nueva contraseña:</label>
                    <input id="recuperar-password" autocomplete="new-password" class="campo_texto" type="password" name="nueva_password" required>

                    <button type="submit" class="boton_guardar">Restablecer</button>
                </form>
            </section>
        </div>
        <section class="panel usuarios-guardados" aria-labelledby="titulo-usuarios">
            <h2 id="titulo-usuarios" class="titulo_formulario">Usuarios guardados</h2>
            <p class="texto-secundario">Las contraseñas están protegidas y no se pueden mostrar. Si olvidaste la tuya, utiliza el formulario de recuperación.</p>
            <?php if ($errorUsuarios !== ''): ?>
                <p role="alert"><?= escaparHtml($errorUsuarios) ?></p>
            <?php else: ?>
                <div class="usuarios-tabla-contenedor" role="region" aria-label="Usuarios guardados" tabindex="0">
                    <table class="usuarios-tabla">
                        <caption>Cuentas registradas actualmente</caption>
                        <thead><tr><th scope="col">ID</th><th scope="col">Usuario</th><th scope="col">Contraseña</th></tr></thead>
                        <tbody>
                            <?php foreach ($usuariosGuardados as $cuenta): ?>
                                <tr>
                                    <td><?= (int) $cuenta['ID'] ?></td>
                                    <td><?= escaparHtml($cuenta['Nombre']) ?></td>
                                    <td>Protegida · No disponible</td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($usuariosGuardados === []): ?>
                                <tr><td colspan="3">Todavía no hay usuarios registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
