<?php
    $Conexi_n = new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASS'), getenv('DB_NAME'), 3306);
    if ($mysqli->connect_errno) {
        die("Error de conexión a con la base de datos: " . $Conexi_n->connect_error);
    }
    $Conexi_n -> set_charset("utf8mb4");
?>