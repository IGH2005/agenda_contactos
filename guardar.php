<?php
// guardar.php
require_once 'config/database.php';

// Validación en servidor
$errores = [];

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

// Validar email si fue proporcionado
if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del email no es válido";
}

// Validar foto
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
    $errores[] = "La foto es obligatoria";
} else {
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

// Si hay errores, redirigir con mensaje
if (!empty($errores)) {
    $mensaje_error = implode(", ", $errores);
    header("Location: crear.php?error=" . urlencode($mensaje_error));
    exit();
}

// Procesar la foto
$foto_nombre = time() . '_' . basename($_FILES['foto']['name']);
$upload_path = 'uploads/' . $foto_nombre;

if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
    header("Location: crear.php?error=Error al subir la foto");
    exit();
}

// Guardar en base de datos con sentencia preparada
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO contactos (nombre, apellido, telefono, email, foto, direccion, notas) 
            VALUES (:nombre, :apellido, :telefono, :email, :foto, :direccion, :notas)";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nombre', $_POST['nombre']);
    $stmt->bindParam(':apellido', $_POST['apellido']);
    $stmt->bindParam(':telefono', $_POST['telefono']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':foto', $foto_nombre);
    $stmt->bindParam(':direccion', $_POST['direccion']);
    $stmt->bindParam(':notas', $_POST['notas']);
    
    $stmt->execute();
    
    header("Location: index.php?mensaje=Contacto creado exitosamente");
    
} catch(PDOException $e) {
    // No mostrar error SQL directamente
    header("Location: crear.php?error=Error al guardar el contacto");
    exit();
}
?>