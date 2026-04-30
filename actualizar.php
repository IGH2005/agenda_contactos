<?php
// actualizar.php
require_once 'config/database.php';

// Validación en servidor
$errores = [];

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: index.php");
    exit();
}

// Validar campos obligatorios
if (empty($_POST['nombre'])) {
    $errores[] = "El nombre es obligatorio";
}
if (empty($_POST['apellido'])) {
    $errores[] = "El apellido es obligatorio";
}
if (empty($_POST['telefono'])) {
    $errores[] = "El teléfono es obligatorio";
}

// Validar email
if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del email no es válido";
}

// Validar nueva foto si se subió
$foto_nombre = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['foto']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        $errores[] = "Formato de imagen no permitido. Use JPG, PNG o GIF";
    }
    
    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $errores[] = "La imagen no puede superar los 2MB";
    }
}

if (!empty($errores)) {
    $mensaje_error = implode(", ", $errores);
    header("Location: editar.php?id=" . $_POST['id'] . "&error=" . urlencode($mensaje_error));
    exit();
}

// Procesar nueva foto si se subió
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $foto_nombre = time() . '_' . basename($_FILES['foto']['name']);
    $upload_path = 'uploads/' . $foto_nombre;
    
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
        header("Location: editar.php?id=" . $_POST['id'] . "&error=Error al subir la foto");
        exit();
    }
}

// Actualizar en base de datos con sentencia preparada
try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($foto_nombre) {
        // Actualizar incluyendo la foto
        $query = "UPDATE contactos SET 
                nombre = :nombre, 
                apellido = :apellido, 
                telefono = :telefono, 
                email = :email, 
                foto = :foto, 
                direccion = :direccion, 
                notas = :notas 
                WHERE id = :id";
    } else {
        // Actualizar sin cambiar la foto
        $query = "UPDATE contactos SET 
                nombre = :nombre, 
                apellido = :apellido, 
                telefono = :telefono, 
                email = :email, 
                direccion = :direccion, 
                notas = :notas 
                WHERE id = :id";
    }
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nombre', $_POST['nombre']);
    $stmt->bindParam(':apellido', $_POST['apellido']);
    $stmt->bindParam(':telefono', $_POST['telefono']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':direccion', $_POST['direccion']);
    $stmt->bindParam(':notas', $_POST['notas']);
    $stmt->bindParam(':id', $_POST['id'], PDO::PARAM_INT);
    
    if ($foto_nombre) {
        $stmt->bindParam(':foto', $foto_nombre);
    }
    
    $stmt->execute();
    
    header("Location: index.php?mensaje=Contacto actualizado exitosamente");
    
} catch(PDOException $e) {
    header("Location: editar.php?id=" . $_POST['id'] . "&error=Error al actualizar el contacto");
    exit();
}
?>