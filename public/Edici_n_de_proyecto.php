<?php
    session_start();
    if(!isset($_SESSION["ID"])){
        ?>
        <script>
            alert("No se inició sesión.");
            window.location = "index.php";
        </script>
        <?php
        exit;
    }
    if(!isset($_SESSION["JSON"])){
        ?>
        <script>
            alert("No se pudo cargar el archivo con las tareas.");
            window.location = "Vista_de_proyectos.php";
        </script>
        <?php
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar proyecto</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <div class="Recuadro_negro_superior">
        <div class="Izquierda">
            <img src="assets/iconos/Logo.jfif" alt="No se pudo cargar la imagen :(." class="Logo">
        </div>
        <div class="Derecha">
            Tu espacio de trabajo.
        </div>
    </div>
    <a href="Vista_de_proyectos.php" class="Enlace_de_regreso">← Volver a proyectos.</a>
    <div class="T_tulo_de_proyecto">Título provisional.</div>
    <div class="Lista_de_tareas">Lista de tareas.</div>
    <div class="Fila">
        <div class="Columna_i_1">Por hacer</div>
        <div class="Columna_i_2">Haciendo</div>
        <div class="Columna_i_3">Hecho</div>
    </div>
    <?php
        $JSON_por_decodificar = $_SESSION["JSON"] ?? '{"Por_hacer":[],"Haciendo":[],"Hecho":[]}';
        $Tareas = json_decode($JSON_por_decodificar, true);
        if(!is_array($Tareas)){
            ?>
            <script>
                alert("Ocurrió un error al cargar las tareas. Se usará un proyecto vacío.");
            </script>
            <?php
            $Tareas = ["Por_hacer" => [], "Haciendo" => [], "Hecho" => []];
        }
        $Tareas["Por_hacer"] = (isset($Tareas["Por_hacer"]) && is_array($Tareas["Por_hacer"])) ? $Tareas["Por_hacer"] : [];
        $Tareas["Haciendo"] = (isset($Tareas["Haciendo"]) && is_array($Tareas["Haciendo"])) ? $Tareas["Haciendo"] : [];
        $Tareas["Hecho"] = (isset($Tareas["Hecho"]) && is_array($Tareas["Hecho"])) ? $Tareas["Hecho"] : [];
        for($i = 0; $i <= max(count($Tareas["Por_hacer"]), max(count($Tareas["Haciendo"]), count($Tareas["Hecho"]))); $i++){
            ?>
            <div class="Fila">
                <?php
                    if($i != count($Tareas["Por_hacer"])){
                ?>
                <div class="<?php
                    $Texto = "";
                    if($i < count($Tareas["Por_hacer"])){
                        echo "Tarjeta_1";
                        $Texto = htmlspecialchars($Tareas["Por_hacer"][$i]["T_tulo"] ?? "", ENT_QUOTES, "UTF-8")."<br>".htmlspecialchars($Tareas["Por_hacer"][$i]["Notas"] ?? "", ENT_QUOTES, "UTF-8");
                    } else {
                        echo "Tarjeta_1_vac_a";
                    }
                    ?>"><?php if($i < count($Tareas["Por_hacer"])){ ?><form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Por_hacer">
                            <input type="hidden" name="Acci_n" value="Derecha">
                            <input type="submit" value="➡️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Por_hacer">
                            <input type="hidden" name="Acci_n" value="Editar">
                            <input type="submit" value="✏️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Por_hacer">
                            <input type="hidden" name="Acci_n" value="Borrar">
                            <input type="submit" value="🗑️">
                        </form>
                        <br> <?php }
                        echo $Texto;
                        ?></div>
                <?php
                    } else {
                        ?>
                        <button id="Abrir_formulario_Por_hacer" class="Nuevo_1">+ Nuevo</button>
                        <?php
                    }
                    if($i != count($Tareas["Haciendo"])){
                ?>
                <div class="<?php
                    $Texto = "";
                    if($i < count($Tareas["Haciendo"])){
                        echo "Tarjeta_2_3";
                        $Texto = htmlspecialchars($Tareas["Haciendo"][$i]["T_tulo"] ?? "", ENT_QUOTES, "UTF-8")."<br>".htmlspecialchars($Tareas["Haciendo"][$i]["Notas"] ?? "", ENT_QUOTES, "UTF-8");
                    } else {
                        echo "Tarjeta_2_3_vac_a";
                    }
                    ?>"><?php if($i < count($Tareas["Haciendo"])){ ?><form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Haciendo">
                            <input type="hidden" name="Acci_n" value="Izquierda">
                            <input type="submit" value="⬅️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Haciendo">
                            <input type="hidden" name="Acci_n" value="Derecha">
                            <input type="submit" value="➡️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Haciendo">
                            <input type="hidden" name="Acci_n" value="Editar">
                            <input type="submit" value="✏️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Haciendo">
                            <input type="hidden" name="Acci_n" value="Borrar">
                            <input type="submit" value="🗑️">
                        </form>
                        <br> <?php } echo $Texto; ?></div>
                <?php
                    } else {
                        ?>
                        <button id="Abrir_formulario_Haciendo" class="Nuevo_2_3">+ Nuevo</button>
                        <?php
                    }
                    if($i != count($Tareas["Hecho"])){
                ?>
                <div class="<?php
                    $Texto = "";
                    if($i < count($Tareas["Hecho"])){
                        echo "Tarjeta_2_3";
                        $Texto = htmlspecialchars($Tareas["Hecho"][$i]["T_tulo"] ?? "", ENT_QUOTES, "UTF-8")."<br>".htmlspecialchars($Tareas["Hecho"][$i]["Notas"] ?? "", ENT_QUOTES, "UTF-8");
                    } else {
                        echo "Tarjeta_2_3_vac_a";
                    }
                    ?>"><?php if($i < count($Tareas["Hecho"])){ ?><form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Hecho">
                            <input type="hidden" name="Acci_n" value="Izquierda">
                            <input type="submit" value="⬅️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Hecho">
                            <input type="hidden" name="Acci_n" value="Editar">
                            <input type="submit" value="✏️">
                        </form>
                        <form action="../src/Actualizar_tareas.php" method="post">
                            <input type="hidden" name="_ndice" value="<?php echo $i; ?>">
                            <input type="hidden" name="Tipo" value="Hecho">
                            <input type="hidden" name="Acci_n" value="Borrar">
                            <input type="submit" value="🗑️">
                        </form>
                        <br> <?php } echo $Texto; ?></div>
                <?php
                    } else {
                        ?>
                        <button id="Abrir_formulario_Hecho" class="Nuevo_2_3">+ Nuevo</button>
                        <?php
                    }
                ?>
            </div>
            <?php
        }
    ?>
    <dialog id="Di_logo_Por_hacer">
        <form action="../src/A_adir_tareas.php" method="post">
            <h3>Completa los datos para la nueva tarea</h3>
            <label for="T_tulo">Título</label><br>
            <input type="text" name="T_tulo"><br><br>
            <label for="T_tulo">Notas</label><br>
            <input type="text" name="Notas"><br><br>
            <input type="hidden" name="Columna" value="Por_hacer">
            <button type="button" id="Cerrar_di_logo_Por_hacer">Cancelar</button>
            <button type="submit">Crear tarea</button>
        </form>
    </dialog>
    <dialog id="Di_logo_Haciendo">
        <form action="../src/A_adir_tareas.php" method="post">
            <h3>Completa los datos para la nueva tarea</h3>
            <label for="T_tulo">Título</label><br>
            <input type="text" name="T_tulo"><br><br>
            <label for="T_tulo">Notas</label><br>
            <input type="text" name="Notas"><br><br>
            <input type="hidden" name="Columna" value="Haciendo">
            <button type="button" id="Cerrar_di_logo_Haciendo">Cancelar</button>
            <button type="submit">Crear tarea</button>
        </form>
    </dialog>
    <dialog id="Di_logo_Hecho">
        <form action="../src/A_adir_tareas.php" method="post">
            <h3>Completa los datos para la nueva tarea</h3>
            <label for="T_tulo">Título</label><br>
            <input type="text" name="T_tulo"><br><br>
            <label for="T_tulo">Notas</label><br>
            <input type="text" name="Notas"><br><br>
            <input type="hidden" name="Columna" value="Hecho">
            <button type="button" id="Cerrar_di_logo_Hecho">Cancelar</button>
            <button type="submit">Crear tarea</button>
        </form>
    </dialog>
    <script>
        const Di_logo_Por_Hacer = document.getElementById("Di_logo_Por_hacer");
        const Di_logo_Haciendo = document.getElementById("Di_logo_Hecho");
        const Di_logo_Hecho = document.getElementById("Di_logo_Haciendo");
        const Abrir_formulario_Por_hacer = document.getElementById("Abrir_formulario_Por_hacer");
        const Abrir_formulario_Haciendo = document.getElementById("Abrir_formulario_Haciendo");
        const Abrir_formulario_Hecho = document.getElementById("Abrir_formulario_Por_hacer");
        const Cerrar_di_logo_Por_hacer = document.getElementById("Cerrar_di_logo_Por_hacer");
        const Cerrar_di_logo_Haciendo = document.getElementById("Cerrar_di_logo_Haciendo");
        const Cerrar_di_logo_Hecho = document.getElementById("Cerrar_di_logo_Por_hacer");
        Abrir_formulario_Por_hacer.addEventListener('click', () => {
            Di_logo_Por_Hacer.showModal();
        });
        Cerrar_di_logo_Por_hacer.addEventListener('click', () => {
            Di_logo_Por_Hacer.close();
        });
        Abrir_formulario_Haciendo.addEventListener('click', () => {
            Di_logo_Haciendo.showModal();
        });
        Cerrar_di_logo_Haciendo.addEventListener('click', () => {
            Di_logo_Haciendo.close();
        });
        Abrir_formulario_Hecho.addEventListener('click', () => {
            Di_logo_Hecho.showModal();
        });
        Cerrar_di_logo_Hecho.addEventListener('click', () => {
            Di_logo_Hecho.close();
        });
    </script>
</body>
</html>