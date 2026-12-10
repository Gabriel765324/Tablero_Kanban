# Registro de decisiones

## Acordadas

- Usar HTML, PHP 8.2 y MySQL 8.4, con `php:8.2-apache` y `mysql:8.4` como bases. La defensa requiere Docker en el equipo receptor.
- Usar dos tablas, `usuarios` y `proyectos`. Cada proyecto pertenece a un usuario. Guardar las tareas en `proyectos.tareas` con `id`, `nombre` y `estado`. Leer mediante `json_decode()` y guardar mediante `json_encode()`.

## Propuestas de arranque

- Usar las rutas de [Arquitectura](arquitectura.md). Se propone permitir fechas opcionales y validar su orden cuando existan ambas, y guardar el estado como texto mientras se acuerdan los valores.
- Mantener la clave foránea sin borrado en cascada hasta acordar la eliminación de cuenta.
- Construir una imagen web y una de base de datos con el SQL de inicialización. Distribuirlas junto con los archivos Compose y la plantilla del entorno.

## Pendientes del equipo

| Tema | Acuerdo requerido |
| --- | --- |
| Inicio de sesión | Campo identificador y restricción de unicidad. |
| Recuperación de contraseña | Incluirla o dejarla fuera del alcance. |
| Estado del proyecto | Confirmar el cambio manual y definir los valores admitidos. |
| Copia de proyecto | Nombre, estado, fechas, tareas e identificadores de la copia. |
| Borrado de cuenta | Tratamiento de sus proyectos y confirmación del usuario. |
| Contratos comunes | Confirmar rutas, nombres de archivos y funciones compartidas. |
| Diseño visual | Acordar la [paleta y la tipografía](paleta.md) si se incorpora CSS. |
| Integración y distribución | Asignar responsables, cuenta de Docker Hub, repositorios y etiquetas. |
