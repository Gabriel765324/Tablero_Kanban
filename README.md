# Tablero Kanban

Aplicación académica para gestionar proyectos y mover tareas entre **Por hacer**, **En progreso** y **Hecho**. Usa HTML, PHP 8.2 con Apache y MySQL 8.4 en dos contenedores Docker.

## Estructura del repositorio

| Ubicación | Uso previsto |
| --- | --- |
| `public/` | Inicio, perfil, editor y vista de proyectos. Consulta el estado de integración de cada pantalla. |
| `public/assets/` | Hojas de estilo, logo y carpetas para JavaScript, fuentes e imágenes. |
| `config/` y `src/` | Configuración de la conexión y código PHP para proyectos y tareas. |
| `database/init/` | Esquema de MySQL en `tablero_kanban.sql`. |
| `datos/` | Espacio reservado para ejemplos JSON. Las tareas se guardan en `proyectos.Tareas`. |

El arranque con Docker queda pendiente de configurar. El [estado](docs/estado.md) registra qué avances están en la rama remota conocida y qué falta integrar.

## Desarrollo y entrega

- [Estado y responsables](docs/estado.md)
- [Decisiones y pendientes](docs/decisiones.md)
- [Arquitectura, rutas y diagrama E-R](docs/arquitectura.md)
- [Estilos, paleta y tipografía](docs/paleta.md)
- [Pruebas manuales](tests/README.md)
- [Entrega, defensa y distribución Docker](docs/entrega.md)
- [Instrucciones para colaborar](AGENTS.md)
- [Consigna del docente](docker_proyecto.pdf)
