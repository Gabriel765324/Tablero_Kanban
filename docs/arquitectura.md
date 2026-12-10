# Arquitectura

La estructura propuesta usa Apache en el servicio `web` y PDO para acceder a `db` por la red interna de Compose. MySQL conservará los datos en el volumen `mysql_data`. Apache servirá `public/`, con `src/` y `config/` fuera de esa raíz.

## Rutas propuestas

| Ruta | Responsable | Uso |
| --- | --- | --- |
| `/` | Camila | Inicio de sesión. |
| `/registro.php` | Camila | Formulario y alta de usuario. |
| `/proyectos.php` | Mathias | Lista y acciones sobre proyectos. |
| `/perfil.php` | Camila | Edición y eliminación de cuenta. |
| `/proyecto.php?id=…` | Gabriel | Metadatos y tareas del proyecto. |
| `/salir.php` | Mathias | Cerrar sesión mediante POST. |

Las páginas pueden mostrar formularios mediante GET y procesar cambios mediante POST. Tras una operación exitosa, redirige para evitar repetirla si se recarga la página.

## Diagrama entidad-relación propuesto

Melissa es responsable de la base de datos, incluido el esquema y su inicialización en MySQL.

```mermaid
erDiagram
    usuarios ||--o{ proyectos : posee
    usuarios {
        INT id PK
        VARCHAR nombre
        VARCHAR clave_hash
    }
    proyectos {
        INT id PK
        INT usuario_id FK
        VARCHAR nombre
        VARCHAR estado
        DATE fecha_inicio
        DATE fecha_fin
        JSON tareas
    }
```

Un proyecto nuevo empieza con `[]`. Como convención inicial, usa los estados internos `por_hacer`, `en_progreso` y `hecho` para las tareas y muestra las etiquetas en español. Cada `id` de tarea es único dentro del proyecto. Usa `JSON_THROW_ON_ERROR` al codificar o decodificar y reindexa el arreglo después de eliminar una tarea para conservar el formato de lista.

El [archivo SQL reservado](../database/init/001-esquema.sql) está vacío. Consulta las [decisiones abiertas](decisiones.md) antes de implementar los contratos de registro y borrado.
