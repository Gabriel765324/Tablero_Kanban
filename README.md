# Tablero Kanban

Tablero de proyectos y tareas con Apache, PHP 8.2 y MySQL 8.4. Docker Compose construye y conecta dos imágenes.

- `aplicacion/public/` contiene las pantallas y recursos visuales.
- `aplicacion/backend/` contiene la conexión PDO y el código interno.
- `base_datos/` contiene la imagen MySQL y el esquema.
- `documentacion/` reúne las guías, pruebas y evidencias.

## Arranque

Si aún no tienes un `.env`, copia `.env.example` a `.env` y configura las credenciales locales. Luego ejecuta:

```powershell
docker compose config --quiet
docker compose up -d --build
docker compose ps
```

Abre [localhost:8080](http://localhost:8080), registra una cuenta y crea un proyecto. `docker compose down` conserva el volumen de MySQL. Si ya tienes una base con un esquema anterior, usa una migración o un volumen de prueba separado.

- [Estado](documentacion/guias/estado.md)
- [Arquitectura y diagrama E-R](documentacion/guias/arquitectura.md)
- [Decisiones](documentacion/guias/decisiones.md)
- [Paleta](documentacion/guias/paleta.md)
- [Pruebas](documentacion/pruebas.md)
- [Entrega y defensa](documentacion/guias/entrega.md)
- [Consigna del docente](docker_proyecto.pdf)
