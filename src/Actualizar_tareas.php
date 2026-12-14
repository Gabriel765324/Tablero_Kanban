<?php
    session_start();
    if(!isset($_SESSION["ID"])){
        ?>
        alert("No se inició sesión.");
        window.location = "index.php";
        <?php
        exit;
    }
    
?>