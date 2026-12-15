<?php
    session_start();
    if(!isset($_SESSION["usuario_id"])){
        ?>
        <script>
            alert("No se inició sesión.");
            window.location = "index.php";
        </script>
        <?php
        exit;
    }
    if(!isset($_SESSION["ID_PROYECTO"])){
        ?>
        <script>
            alert("No se eligió un proyecto.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    if(!isset($_POST["_ndice"])){
        ?>
        <script>
            alert("No se llenó el formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    $_ndice = $_POST["_ndice"];
    $Tipo = $_POST["Tipo"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de tarea.</title>
    <link rel="stylesheet" href="../public/assets/css/Estilo_b_sico.css">
</head>
<body>
    <form action="Tarea_editada.php" method="post">
        <h3>Completa los datos para modificar la tarea</h3>
        <label for="T_tulo">Título</label><br>
        <input type="text" name="T_tulo"><br><br>
        <label for="Notas">Notas</label><br>
        <input type="text" name="Notas"><br><br>
        <input type="hidden" name="_ndice" value="<?php echo $_ndice; ?>">
        <input type="hidden" name="Tipo" value="<?php echo $Tipo; ?>">
        <a href="../public/Edici_n_de_proyecto.php"><button type="button">Cancelar</button></a>
        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>