# Colaboración en Tablero Kanban

- Lee [Estado](docs/estado.md), [Decisiones](docs/decisiones.md) y [Arquitectura](docs/arquitectura.md) antes de cambiar contratos compartidos.
- Mantén la compatibilidad con PHP 8.2, MySQL 8.4 y Docker Compose. Escribe las rutas públicas en `public/`, la lógica compartida en `src/` y la configuración interna en `config/`.
- Usa PDO con consultas parametrizadas, `password_hash()` y `password_verify()`. Regenera la sesión al autenticar, exige sesión en rutas privadas, valida tokens CSRF para formularios que cambien estado y filtra proyectos por usuario autenticado. Escapa el contenido al renderizar HTML.
- Mantén las tareas como un arreglo JSON con `id`, `nombre` y `estado`. Valida las modificaciones en el servidor. Si dos solicitudes pueden editar las tareas, protege la lectura y escritura con una transacción y bloqueo de fila o con control de versión.
- Mantén credenciales reales, volcados, imágenes exportadas y datos privados fuera de Git. Usa `.env.example` para documentar variables.
- Actualiza el estado, las decisiones y las pruebas cuando cambie el comportamiento. Verifica con Docker Compose y registra las comprobaciones pendientes.
