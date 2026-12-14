# Pruebas manuales

Registra fecha, equipo, resultados y hallazgos. Todas las pruebas están pendientes.

| Escenario | Resultado esperado |
| --- | --- |
| Levantar Compose con un volumen nuevo | MySQL inicializa el esquema y la página de inicio de sesión se puede abrir. |
| Ejecutar `conectarBaseDeDatos()` con las variables del servicio web | Se obtiene una conexión PDO y `SELECT 1` devuelve `1`. |
| Crear cuenta, iniciar sesión, cerrar sesión y volver a entrar | La cuenta persiste y las rutas privadas requieren autenticación. |
| Iniciar sesión y navegar de Mis proyectos a Mi perfil | Ambas páginas reconocen la misma cuenta mediante `usuario_id`. |
| Crear, listar, editar, copiar y borrar un proyecto | Los cambios persisten. La copia queda como otro proyecto y conserva sus datos iniciales al modificar el original. |
| Enviar el formulario con título vacío o token inválido | Se devuelve un error y no cambia la base de datos. |
| Crear con fechas iguales, con una fecha inexistente, sin una fecha o con el fin anterior al inicio | Se aceptan las fechas iguales y se rechazan los demás casos sin crear un proyecto. |
| Copiar un proyecto con ambas fechas registradas | La copia conserva las dos fechas y usa el título indicado. |
| Recargar después de crear o copiar y volver a la vista tras cerrar sesión | La recarga no duplica el proyecto y la vista privada redirige al inicio. |
| Añadir, renombrar, mover y borrar tareas | La recarga conserva los datos y cada tarea aparece en su columna. |
| Intentar abrir o modificar un proyecto de otra cuenta | La acción se rechaza y los datos permanecen intactos. |
| Actualizar perfil y borrar cuenta | Se aplican los cambios y el borrado sigue el acuerdo del equipo. |
| Reiniciar Compose | Los datos persisten en el volumen. |
| Cargar las imágenes exportadas en otro equipo | La aplicación arranca con Docker y permite demostrar el CRUD. |
