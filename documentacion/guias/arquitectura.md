# Arquitectura

Apache sirve `aplicacion/public/`. Las consultas y la conexión PDO están en `aplicacion/backend/`, fuera de la raíz web. Compose conecta PHP con MySQL y el volumen `mysql_data` conserva los datos.

| Ruta | Uso |
| --- | --- |
| `/` | Inicio y registro. |
| `/proyectos.php` | Listar, crear, copiar y borrar proyectos. |
| `/tablero.php?id=…` | Editar título, estado y tareas. |
| `/perfil.php` | Editar y borrar la cuenta. |
| `/cerrar_sesion.php` | Cerrar sesión por POST. |

La sesión guarda `usuario_id`. Las consultas de proyectos validan su propietario. Los formularios de escritura validan CSRF y el editor bloquea la fila mientras guarda sus cambios.

```mermaid
erDiagram
    usuarios ||--o{ proyectos : posee
    usuarios {
        INT ID PK
        VARCHAR Nombre UK
        VARCHAR Clave_hash
    }
    proyectos {
        INT ID PK
        INT Usuario_ID FK
        VARCHAR Titulo
        VARCHAR Estado
        JSON Tareas
    }
```

El nombre real de la columna es `Título`. El [esquema](../../base_datos/kanban.sql) guarda las tareas como JSON. El editor escribe un arreglo con `id`, `nombre`, `estado` y notas opcionales. Puede leer el formato agrupado del editor anterior y lo convierte al guardar.
