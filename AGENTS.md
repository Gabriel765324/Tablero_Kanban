# Colaboración en Tablero Kanban

- Lee [Estado](documentacion/guias/estado.md), [Decisiones](documentacion/guias/decisiones.md) y [Arquitectura](documentacion/guias/arquitectura.md) antes de cambiar contratos.
- Mantén PHP 8.2, MySQL 8.4 y Docker Compose. Las rutas públicas van en `aplicacion/public/` y el código interno en `aplicacion/backend/`.
- Usa PDO parametrizado, contraseñas con `password_hash()` y `password_verify()`, sesiones regeneradas al autenticar, CSRF en escrituras y verificación de propietario. Escapa contenido dinámico en HTML.
- Guarda las tareas como arreglo JSON con `id`, `nombre` y `estado`. Protege las escrituras concurren­tes con una transacción y bloqueo de fila.
- Mantén credenciales, volcados privados e imágenes exportadas fuera de Git. Actualiza el estado y las pruebas cuando cambie el comportamiento.
