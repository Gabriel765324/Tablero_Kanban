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
    if(!isset($_POST["T_tulo"])){
        ?>
        <script>
            alert("No se llenó el formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    $T_tulo = $_POST["T_tulo"];
    $Notas = $_POST["Notas"];
    $Columna = $_POST["Columna"];
    if($Columna !== "Por_hacer" and $Columna !== "Haciendo" and $Columna !== "Hecho"){
        ?>
        <script>
            alert("No modifiques esos valores del formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    include("Conectar_con_la_base_de_datos.php");
    $JSON_por_decodificar = $_SESSION["JSON"] ?? '{"Por_hacer":[],"Haciendo":[],"Hecho":[]}';
    $Tareas = json_decode($JSON_por_decodificar, true);
    if(!is_array($Tareas)) $Tareas = ["Por_hacer" => [], "Haciendo" => [], "Hecho" => []];
    $Tareas["Por_hacer"] = (isset($Tareas["Por_hacer"]) && is_array($Tareas["Por_hacer"])) ? $Tareas["Por_hacer"] : [];
    $Tareas["Haciendo"] = (isset($Tareas["Haciendo"]) && is_array($Tareas["Haciendo"])) ? $Tareas["Haciendo"] : [];
    $Tareas["Hecho"] = (isset($Tareas["Hecho"]) && is_array($Tareas["Hecho"])) ? $Tareas["Hecho"] : [];
    $Tareas[$Columna][] = ["T_tulo" => $T_tulo, "Notas" => $Notas];
    $Nuevo_JSON = json_encode($Tareas, JSON_UNESCAPED_UNICODE);
    $_SESSION["JSON"] = $Nuevo_JSON;
    $Consulta = $Conexi_n -> prepare("UPDATE `Proyectos` SET `Tareas` = ? WHERE `ID` = ? AND `Usuario_ID` = ?");
    $Consulta -> bind_param("sii", $Nuevo_JSON, $_SESSION["ID_PROYECTO"], $_SESSION["usuario_id"]);
    $Consulta -> execute();
    $Consulta -> close();
    ?>
    <script>
        alert("Se añadió la tarea.");
        window.location = "Edici_n_de_proyecto.php";
    </script>
    <?php
    exit;
?>