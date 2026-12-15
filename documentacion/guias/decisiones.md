# Decisiones

- Mantener dos imágenes, PHP 8.2 y MySQL 8.4, con un archivo Compose.
- Conservar `usuarios`, `proyectos` y el campo `Título`. El alta de un proyecto pide el título. El estado inicial es `por_hacer`.
- Usar `por_hacer`, `en_progreso` y `hecho` para las tareas. Una copia conserva el estado y las tareas y usa el título indicado.
- Usar PDO y mantener `DB_PASS` como variable de contraseña. El borrado de cuenta elimina sus proyectos en cascada.
- Conservar provisionalmente el flujo de recuperación existente según lo indicado. Sigue pendiente verificar la identidad de quien solicita el cambio de contraseña.
- La fuente final y las etiquetas para Docker Hub quedan pendientes de confirmación.
