# Estado del proyecto

Actualizado el 14 de diciembre de 2026.

La revisión usa el árbol local y la referencia local de `origin/main` después del merge `daa73b9`, que incorporó la conexión PDO y la configuración de Compose.

| Área | Responsable | Estado y alcance |
| --- | --- | --- |
| Inicio de sesión | Camila | `public/index.php` incluye inicio, registro y recuperación. Existe también `public/LogOut.php`. Pendiente integrar PDO y la sesión y resolver la recuperación de contraseña. |
| Vista de proyectos | Mathias | Implementados el listado, las acciones y el cierre de sesión. La creación y la copia usan el esquema sin fechas. Pendiente probar con MySQL y los demás módulos. |
| Edición de perfil | Camila | Las acciones están en `public/Perfil.php`. Pendiente integrar PDO y abrir la sesión antes de comprobar el usuario. Falta validar CSRF en los formularios y escapar el nombre al mostrarlo. |
| Edición de proyecto | Gabriel | `origin/main` contiene el tablero y los formularios para añadir, editar, mover y borrar tareas. Pendiente enlazar el proyecto real, integrar sesión, rutas y persistencia, y añadir la edición del título y estado. |
| Base de datos | Melissa (asignación inicial) | Gabriel aportó el esquema en `database/init/tablero_kanban.sql`. Pendiente probar su inicialización en MySQL 8.4. |
| Conexión PHP a MySQL | Mathias | Función PDO compartida disponible. Pendiente integrarla en inicio, perfil y editor, y probarla contra MySQL. |
| Estilos y recursos | Equipo | Inicio, perfil y editor ya referencian CSS. El editor incluye un logo. Falta confirmar la fuente y aplicar estilos a Mis proyectos. Consulta la [paleta actual](paleta.md). |
| Infraestructura Docker | Por asignar | Compose y los Dockerfiles de Apache/PHP y MySQL tienen una primera versión. Pendiente construir ambas imágenes y probar el arranque con un volumen nuevo. |
| Integración y defensa | Por asignar | Pendiente integrar módulos, medir rendimiento, exportar, desplegar en otro equipo y publicar en Docker Hub. |

Para probar el recorrido **Inicio → Mis proyectos → Mi perfil**, primero hay que integrar PDO y la sesión en los archivos de Camila y apuntar el enlace de proyectos a `/Perfil.php`, respetando las mayúsculas en Docker. La integración del editor queda pendiente.
