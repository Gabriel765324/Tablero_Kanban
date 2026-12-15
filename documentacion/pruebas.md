# Pruebas manuales

La prueba local con PHP 8.2.36 y MySQL 9.7.4 verificó el registro, el inicio de sesión, el aislamiento entre dos usuarios, la creación, copia y borrado de proyectos, la edición de título y estado, el alta, edición, movimiento y borrado de tareas, el cambio de nombre y el cierre de sesión. Queda pendiente repetir el flujo con las imágenes Docker y MySQL 8.4.

| Escenario | Resultado esperado |
| --- | --- |
| Levantar Compose con un volumen nuevo | MySQL inicializa el esquema y la página de inicio de sesión se puede abrir. |
| Ejecutar `conectarBaseDeDatos()` con las variables del servicio web | Se obtiene una conexión PDO y `SELECT 1` devuelve `1`. |
| Crear cuenta, iniciar sesión, cerrar sesión y volver a entrar | La cuenta persiste y las rutas privadas requieren autenticación. |
| Iniciar sesión y navegar de Mis proyectos a Mi perfil | Ambas páginas reconocen la misma cuenta mediante `usuario_id`. |
| Crear, listar, editar, copiar y borrar un proyecto | Los cambios persisten. La copia queda como otro proyecto y conserva sus datos iniciales al modificar el original. |
| Enviar el formulario con título vacío o token inválido | Se devuelve un error y no cambia la base de datos. |
| Crear un proyecto ingresando solo el título | Se guarda con ese título, el estado inicial y las tareas vacías. |
| Copiar un proyecto indicando otro título | La copia usa el título indicado y conserva el estado y las tareas del original. |
| Recargar después de crear o copiar y volver a la vista tras cerrar sesión | La recarga no duplica el proyecto y la vista privada redirige al inicio. |
| Añadir, renombrar, mover y borrar tareas | La recarga conserva los datos y cada tarea aparece en su columna. |
| Intentar abrir o modificar un proyecto de otra cuenta | La acción se rechaza y los datos permanecen intactos. |
| Actualizar perfil y borrar cuenta | Se aplican los cambios y el borrado sigue el acuerdo del equipo. |
| Reiniciar Compose | Los datos persisten en el volumen. |
| Cargar las imágenes exportadas en otro equipo | La aplicación arranca con Docker y permite demostrar el CRUD. |

## Verificacion de la interfaz del ZIP

- Sintaxis de los nueve archivos PHP validada con PHP 8.2.12, sin errores.
- Comprobado que el bloque PHP inicial de las cuatro paginas coincide con el original antes de integrar el ZIP.
- Prueba HTTP local: inicio y CSS devuelven 200; inicio conserva los tres formularios y CSRF; perfil, proyectos y tablero redirigen al inicio sin sesion. Sin avisos ni errores fatales en estas solicitudes.
- Confirmada la inclusion de reglas CSS para movil y movimiento reducido. Pendiente verificar visualmente las paginas y repetir el CRUD autenticado con MySQL y Docker; estas comprobaciones no se ejecutaron durante esta integracion.

## Tabla de usuarios del inicio

Validada la sintaxis PHP y la carga del inicio sin configuracion de base de datos: muestra un aviso controlado para la tabla. Pendiente verificar con MySQL: lista ID y nombre por ID ascendente, refleja altas y cambios al recargar, escapa nombres con caracteres HTML y muestra el estado vacio sin cuentas. Las contrasenas y sus hashes no forman parte de la consulta de la tabla.
