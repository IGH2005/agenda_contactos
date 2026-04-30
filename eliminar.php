<?php
// eliminar.php
require_once 'config/database.php';

// Usar POST para eliminación (más seguro que GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_POST['id'];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Primero obtener el nombre de la foto para eliminarla
    $query_select = "SELECT foto FROM contactos WHERE id = :id";
    $stmt_select = $db->prepare($query_select);
    $stmt_select->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt_select->execute();
    $contacto = $stmt_select->fetch();
    
    // Eliminar el contacto con sentencia preparada
    $query = "DELETE FROM contactos WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    // Eliminar el archivo de foto si existe
    if ($contacto && !empty($contacto['foto'])) {
        $foto_path = 'uploads/' . $contacto['foto'];
        if (file_exists($foto_path)) {
            unlink($foto_path);
        }
    }
    
    header("Location: index.php?mensaje=Contacto eliminado exitosamente");
    
} catch(PDOException $e) {
    header("Location: index.php?error=Error al eliminar el contacto");
    exit();
}
?>