<?php
// activar sesión actual
session_start();
session_unset();
// borrar datos de sesión
session_destroy();
// enviar de vuelta al inicio
header("Location: index.php");
exit;
?>