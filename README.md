# Tablero Kanban

Aplicación académica para gestionar proyectos y mover tareas entre **Por hacer**, **En progreso** y **Hecho**. Usa HTML, PHP 8.2 con Apache y MySQL 8.4 en dos contenedores Docker.

## Estructura inicial

| Ubicación | Uso previsto |
| --- | --- |
| `public/` | Entradas PHP y archivos HTML en `public/html/`. |
| `public/assets/` | CSS, JavaScript opcional, fuentes, imágenes e iconos. |
| `config/` y `src/` | Configuración y código compartido cuando el equipo lo implemente. |
| `database/init/` | SQL de inicialización de MySQL. |
| `datos/` | Archivos JSON de ejemplo. Las tareas se almacenarán en MySQL. |

Los archivos técnicos están vacíos para que el equipo los complete. El arranque con Docker queda pendiente de configurar.

## Desarrollo y entrega

- [Estado y responsables](docs/estado.md)
- [Decisiones y pendientes](docs/decisiones.md)
- [Arquitectura, rutas y diagrama E-R](docs/arquitectura.md)
- [Paleta y tipografía por acordar](docs/paleta.md)
- [Pruebas manuales](tests/README.md)
- [Entrega, defensa y distribución Docker](docs/entrega.md)
- [Instrucciones para colaborar](AGENTS.md)
- [Consigna del docente](docker_proyecto.pdf)
