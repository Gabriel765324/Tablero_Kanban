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
    $Acci_n = $_POST["Acci_n"];
    if($Tipo !== "Por_hacer" and $Tipo !== "Haciendo" and $Tipo !== "Hecho"){
        ?>
        <script>
            alert("No modifiques esos valores del formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    if($Acci_n !== "Izquierda" and $Acci_n !== "Derecha" and $Acci_n !== "Borrar"){
        ?>
        <script>
            alert("No modifiques esos valores del formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    if($Acci_n === "Izquierda" and $Tipo === "Por_hacer"){
        ?>
        <script>
            alert("No modifiques esos valores del formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    if($Acci_n === "Derecha" and $Tipo === "Hecho"){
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
    if($_ndice >= count($Tareas[$Tipo])){
        ?>
        <script>
            alert("No modifiques esos valores del formulario.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
    $Nueva_columna = "";
    if($Acci_n === "Izquierda"){
        if($Tipo === "Haciendo") $Nueva_columna = "Por_hacer";
        else $Nueva_columna = "Haciendo";
        $Tarea_a_mover = $Tareas[$Tipo][$_ndice];
        array_splice($Tareas[$Tipo], $_ndice, 1);
        $Tareas[$Nueva_columna][] = $Tarea_a_mover;
    }
    if($Acci_n === "Derecha"){
        if($Tipo === "Haciendo") $Nueva_columna = "Hecho";
        else $Nueva_columna = "Haciendo";
        $Tarea_a_mover = $Tareas[$Tipo][$_ndice];
        array_splice($Tareas[$Tipo], $_ndice, 1);
        $Tareas[$Nueva_columna][] = $Tarea_a_mover;
    }
    if($Acci_n === "Borrar") array_splice($Tareas[$Tipo], $_ndice, 1);
    $Nuevo_JSON = json_encode($Tareas, JSON_UNESCAPED_UNICODE);
    $_SESSION["JSON"] = $Nuevo_JSON;
    $Consulta = $Conexi_n -> prepare("UPDATE `Proyectos` SET `Tareas` = ? WHERE `ID` = ? AND `Usuario_ID` = ?");
    $Consulta -> bind_param("sii", $Nuevo_JSON, $_SESSION["ID_PROYECTO"], $_SESSION["usuario_id"]);
    $Consulta -> execute();
    $Consulta -> close();
    ?>
    <script>
        alert("Se modificó la tarea.");
        window.location = "Edici_n_de_proyecto.php";
    </script>
    <?php
    exit;
?>