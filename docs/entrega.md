# Entrega y defensa

La consigna fija la presentación para el **15 de diciembre**, con hasta **10 minutos de defensa** y **3 minutos de preguntas**. Permite grupos de hasta cuatro integrantes. Consulta el [PDF del docente](../docker_proyecto.pdf).

| Ponderación | Evidencia |
| --- | --- |
| 35 % | Explicar la estructura del proyecto y sus imágenes, contenedores, red y volumen. |
| 35 % | Demostrar el rendimiento, guardar y exportar las imágenes y desplegarlas en otro equipo con Docker. |
| 30 % | Exportar las imágenes del proyecto y publicarlas en Docker Hub. |
| Puntaje extra | Mostrar el diagrama E-R y la implementación de la BD con una imagen Docker. Probar la descarga desde Docker Hub y el arranque en otro equipo. |

La presentación debe incluir la descripción del proyecto, la estructura de imágenes y contenedores, una captura de la ventana principal y la descripción de las imágenes base de Docker Hub. Después, demuestra el funcionamiento de la aplicación. Para rendimiento, ejecuta un flujo representativo de proyectos y tareas, muestra `docker stats --no-stream` y registra el equipo, el volumen de datos de prueba y el tiempo observado para el flujo.

## Construir y exportar

Este procedimiento queda pendiente hasta que el equipo configure las imágenes y Docker Compose.

En el repositorio, configura `WEB_IMAGE` y `DB_IMAGE` en `.env` con los nombres y etiquetas definitivos de Docker Hub. Los siguientes comandos usan `cuenta` y `v1` como ejemplo. Usa etiquetas idénticas en los comandos y en ambos equipos.

```sh
docker compose build
docker compose up -d
docker image save -o entrega/exportaciones/kanban-v1.tar cuenta/kanban-web:v1 cuenta/kanban-db:v1
```

Transfiere `kanban-v1.tar`, `compose.yaml` y `.env.example`. En el equipo receptor, copia la plantilla a `.env` y configura las mismas etiquetas en `WEB_IMAGE` y `DB_IMAGE`. Desde esa carpeta ejecuta:

```sh
docker image load -i kanban-v1.tar
docker compose -f compose.yaml up -d --pull never
docker compose -f compose.yaml ps
```

Abre la aplicación y ejecuta el CRUD con una cuenta de prueba. La imagen de MySQL incluye el esquema inicial. Los datos creados en el entorno de origen viven en su volumen. Si la defensa requiere datos precargados, prepara una carga de prueba sin datos privados. Verifica que las imágenes se hayan construido para una arquitectura que soporte el equipo receptor.

## Publicar y comprobar la descarga

Con los repositorios y la cuenta asignados, ejecuta `docker login` y desde el repositorio ejecuta `docker compose push`. Para comprobar la descarga en el equipo receptor con el mismo Compose y sus etiquetas configuradas, ejecuta:

```sh
docker compose -f compose.yaml pull
docker compose -f compose.yaml up -d
```

Registra las etiquetas y el resultado en [evidencias](../entrega/evidencias/README.md).
