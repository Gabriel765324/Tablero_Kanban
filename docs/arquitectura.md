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

## Integración de la vista de proyectos

- El inicio debe llamar a `session_start()` antes de enviar HTML. Tras verificar la contraseña, debe llamar a `session_regenerate_id(true)`, guardar el ID en `$_SESSION['usuario_id']` y redirigir a `/proyectos.php`.
- `public/proyectos.php` ya abre la sesión y lee `usuario_id`. Queda pendiente abrir la sesión en `public/Perfil.php` antes de leer esa misma clave. La ruta del archivo actual es `/Perfil.php`.
- La conexión compartida está en `config/database.php` y expone `conectarBaseDeDatos(): PDO`. Desde una página en `public/`, incluye el archivo con `require_once __DIR__ . '/../config/database.php';` y llama a `$pdo = conectarBaseDeDatos();`. Las consultas de proyectos viven en `src/proyectos.php`.
- `public/index.php` y `public/Perfil.php` todavía apuntan a `../../config/database.php`. En ambos queda pendiente corregir la ruta y llamar a la función para obtener `$pdo` antes de consultar MySQL.
- PHP necesita `pdo_mysql` y las variables de [la plantilla de entorno](../.env.example). Compose deberá pasarlas al servicio web. Para un MySQL local, usa `DB_HOST=127.0.0.1` y el puerto de ese servidor.
- La vista usa `Título`, `Fecha_inicio` y `Fecha_fin` del [SQL de Gabriel](../database/init/tablero_kanban.sql). El alta usa un ID generado por MySQL, y el borrado y la copia se limitan al dueño en la propia consulta.
- Cada enlace de proyecto abre `/proyecto.php?id=…`. El editor debe comprobar también la propiedad antes de mostrar o modificar datos.

## Editor y cierre de sesión en el código existente

- El editor actual está en `public/Edici_n_de_proyecto.php`. En `origin/main` usa `src/A_adir_tareas.php`, `src/Actualizar_tareas.php`, `src/Editar_tareas.php` y `src/Tarea_editada.php` para añadir, mover, borrar y editar tareas. Los únicos puntos de entrada accesibles desde el navegador deberán estar bajo `public/`, así que los formularios necesitan rutas públicas que llamen a la lógica de `src/`.
- Gabriel usa `ID`, `ID_PROYECTO` y `JSON` en la sesión y agrupa las tareas en `Por_hacer`, `Haciendo` y `Hecho`. Falta integrar el ID autenticado común, cargar las tareas del proyecto autorizado y acordar un formato con la vista de proyectos. Sus consultas de actualización también necesitan usar el nombre `proyectos` del esquema y la conexión PDO compartida.
- Camila añadió `public/LogOut.php`. La vista de Mathias usa `public/salir.php` con POST y token CSRF. Falta confirmar la ruta común de cierre de sesión.

## Diagrama entidad-relación propuesto

El esquema de [Gabriel](../database/init/tablero_kanban.sql) está disponible para las pruebas de integración.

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
        VARCHAR título
        VARCHAR estado
        DATE fecha_inicio
        DATE fecha_fin
        JSON tareas
    }
```

Un proyecto nuevo empieza con `[]`. Como convención inicial, usa los estados internos `por_hacer`, `en_progreso` y `hecho` para las tareas y muestra las etiquetas en español. Cada `id` de tarea es único dentro del proyecto. Usa `JSON_THROW_ON_ERROR` al codificar o decodificar y reindexa el arreglo después de eliminar una tarea para conservar el formato de lista.

Consulta las [decisiones abiertas](decisiones.md) antes de integrar el registro y el borrado de cuenta.
