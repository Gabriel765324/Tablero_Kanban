# Estado del proyecto

| Área | Responsable | Estado |
| --- | --- | --- |
| Inicio y perfil | Camila | Integrados con PDO y la sesión de la aplicación. |
| Vista de proyectos | Mathias | Listado, creación, copia, borrado y acceso al tablero. |
| Tablero | Gabriel | Edición de título y estado, y alta, edición, movimiento y borrado de tareas. |
| Base de datos | Melissa y Gabriel | Esquema de dos tablas incluido en la imagen MySQL. |
| Entrega | Equipo | Pendiente probar los contenedores con MySQL 8.4, desplegar en otro equipo y publicar las imágenes. |

Consulta las [pruebas](../pruebas.md) y la [guía de entrega](entrega.md).

## Interfaz actualizada

Integrados los cinco archivos de `Kanban_interfaz_actualizada.zip`: inicio, perfil, proyectos, tablero y estilos compartidos. Incluye navegacion uniforme, tarjetas, contadores de tareas, formularios accesibles y reglas para pantallas pequenas. Se conserva la logica PHP existente.

La pagina de inicio incluye una tabla publica con ID y nombre de las cuentas. No consulta ni muestra hashes ni contrasenas.
