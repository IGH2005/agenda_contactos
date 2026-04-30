Nombres de los integrantes del equipo
- Isaac Gómez Hernandes
- Manuel Eleazar Masariegoz Camas
- Alfonso de Jesús Hernández Tondopo
-------------------------------------------------------------------------------------------------------------------------
Nombre de la materia
- Programacion web
-------------------------------------------------------------------------------------------------------------------------
Descripción del proyecto
Aplicación web dinámica para la gestión completa de una agenda de contactos, desarrollada con PHP y MySQL utilizando PDO para la conexión a base de datos. El sistema implementa todas las operaciones CRUD (Crear, Leer, Actualizar, Eliminar) con un enfoque en seguridad, validación de datos y buenas prácticas de desarrollo.
La aplicación permite a los usuarios mantener un registro organizado de sus contactos, incluyendo información personal como nombre, teléfono, email, dirección, notas personales y una foto de perfil. Cada contacto puede ser visualizado, editado y eliminado de manera segura.
-------------------------------------------------------------------------------------------------------------------------
Tecnologías utilizadas (PHP, MySQL, PDO)
- PHP:Lógica de negocio, procesamiento de formularios
- MySQL: Almacenamiento persistente de datos
- PDO: Capa de abstracción para acceso a base de datos
- HTML: Estructura de las páginasEstructura de las páginas
- CSS: Estilos y diseño responsivo
- JavaScript (confirmaciones)
-------------------------------------------------------------------------------------------------------------------------
Funcionalidades implementadas

CREATE - Crear Contactos
- Formulario con validación HTML5
- Subida de foto de perfil con validación (tamaño 2MB, formatos JPG/PNG/GIF)
- Validación en servidor de campos obligatorios
- Sanitización de datos antes de insertar
- Archivo: crear.php (vista), guardar.php (lógica)

READ - Leer Contactos
- Listado completo: Vista tipo grid/tarjetas con todos los contactos
- Vista individual: Página detallada con toda la información del contacto
- Ordenamiento por fecha de creación (más recientes primero)
- Archivos: index.php (listado), ver.php (detalle)

UPDATE - Actualizar Contactos
- Formulario precargado con datos del contacto
- Opción de mantener o cambiar la foto
- Validación completa al actualizar
- Archivos: editar.php (vista), actualizar.php (lógica)

DELETE - Eliminar Contactos
- Confirmación previa con JavaScript
- Eliminación mediante método POST (más seguro)
- Eliminación automática del archivo de foto
- Archivo: eliminar.php (solo lógica POST)