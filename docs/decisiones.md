# Registro de decisiones

## Acordadas

- Usar HTML, PHP 8.2 y MySQL 8.4, con `php:8.2-apache` y `mysql:8.4` como bases. La defensa requiere Docker en el equipo receptor.
- Usar dos tablas, `usuarios` y `proyectos`. Cada proyecto pertenece a un usuario. Guardar las tareas en `proyectos.tareas` con `id`, `nombre` y `estado`. Leer mediante `json_decode()` y guardar mediante `json_encode()`.
- Usar `proyectos.usuario_id` como clave foránea a `usuarios.id`. La vista toma el ID autenticado de la sesión de PHP y limita las operaciones a ese propietario.
- Conservar `proyectos.Título` del esquema de Gabriel. La creación exige `Fecha_inicio` y `Fecha_fin`, y el fin debe ser igual o posterior al inicio.
- Usar `conectarBaseDeDatos(): PDO` en `config/database.php` como conexión compartida. La configuración de PHP conserva `DB_PASS`, que ya usa el conector de Gabriel.

## Propuestas de arranque

- Usar las rutas de [Arquitectura](arquitectura.md) y guardar el estado como texto mientras se acuerdan los valores.
- Construir una imagen web y una de base de datos con el SQL de inicialización. Distribuirlas junto con los archivos Compose y la plantilla del entorno.
- La vista usa provisionalmente `por_hacer` como estado inicial y tareas `[]`. Al copiar, el usuario indica el título. La copia recibe un ID de proyecto nuevo y conserva el estado, las fechas y el arreglo de tareas, incluidos sus IDs locales. El límite provisional del título es de 150 caracteres.

## Pendientes del equipo

| Tema | Acuerdo requerido |
| --- | --- |
| Inicio de sesión | Campo identificador y restricción de unicidad. |
| Recuperación de contraseña | El flujo actual permite cambiar la contraseña con el nombre de usuario. Deshabilitar el formulario y su procesamiento hasta contar con una verificación de identidad o retirar la función del alcance. |
| Estado del proyecto | Confirmar el cambio manual y definir los valores admitidos. |
| Copia de proyecto | Nombre, estado, fechas, tareas e identificadores de la copia. |
| Borrado de cuenta | El SQL de Gabriel ya elimina los proyectos en cascada. Confirmar con el equipo ese comportamiento y la validación de la solicitud. |
| Contratos comunes | Confirmar rutas, nombres de archivos y funciones compartidas. |
| Formato de tareas | El editor agrupa por columnas y el contrato de proyectos prevé un arreglo de tareas con ID, nombre y estado. Acordar una representación para leer, modificar y copiar el contenido de `Tareas`. |
| Diseño visual | Acordar la [paleta y la tipografía](paleta.md) si se incorpora CSS. |
| Integración y distribución | Asignar responsables, cuenta de Docker Hub, repositorios y etiquetas. |
