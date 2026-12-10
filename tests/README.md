# Pruebas manuales

Registra fecha, equipo, resultados y hallazgos. Todas las pruebas están pendientes.

| Escenario | Resultado esperado |
| --- | --- |
| Levantar Compose con un volumen nuevo | MySQL inicializa el esquema y la página de inicio de sesión se puede abrir. |
| Crear cuenta, iniciar sesión, cerrar sesión y volver a entrar | La cuenta persiste y las rutas privadas requieren autenticación. |
| Crear, listar, editar, copiar y borrar un proyecto | Los cambios persisten y la copia sigue el acuerdo del equipo. |
| Añadir, renombrar, mover y borrar tareas | La recarga conserva los datos y cada tarea aparece en su columna. |
| Intentar abrir o modificar un proyecto de otra cuenta | La acción se rechaza y los datos permanecen intactos. |
| Actualizar perfil y borrar cuenta | Se aplican los cambios y el borrado sigue el acuerdo del equipo. |
| Reiniciar Compose | Los datos persisten en el volumen. |
| Cargar las imágenes exportadas en otro equipo | La aplicación arranca con Docker y permite demostrar el CRUD. |
