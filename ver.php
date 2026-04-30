<?php
// ver.php
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Consulta segura con sentencia preparada
$query = "SELECT * FROM contactos WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
$stmt->execute();
$contacto = $stmt->fetch();

if (!$contacto) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?> - Mi Agenda</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <?php include 'includes/menu.php'; ?>
        
        <div class="content">
            <h1>Detalle del Contacto</h1>
            
            <div class="contacto-detalle">
                <img src="uploads/<?php echo htmlspecialchars($contacto['foto']); ?>" 
                    alt="Foto de <?php echo htmlspecialchars($contacto['nombre']); ?>"
                    class="foto-detalle">
                
                <div class="detalle-item">
                    <div class="detalle-label">Nombre completo:</div>
                    <div class="detalle-valor">
                        <?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?>
                    </div>
                </div>
                
                <div class="detalle-item">
                    <div class="detalle-label">Teléfono:</div>
                    <div class="detalle-valor">📞 <?php echo htmlspecialchars($contacto['telefono']); ?></div>
                </div>
                
                <?php if (!empty($contacto['email'])): ?>
                <div class="detalle-item">
                    <div class="detalle-label">Email:</div>
                    <div class="detalle-valor">✉️ <?php echo htmlspecialchars($contacto['email']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($contacto['direccion'])): ?>
                <div class="detalle-item">
                    <div class="detalle-label">Dirección:</div>
                    <div class="detalle-valor">📍 <?php echo nl2br(htmlspecialchars($contacto['direccion'])); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($contacto['notas'])): ?>
                <div class="detalle-item">
                    <div class="detalle-label">Notas:</div>
                    <div class="detalle-valor">📝 <?php echo nl2br(htmlspecialchars($contacto['notas'])); ?></div>
                </div>
                <?php endif; ?>
                
                <div class="detalle-item">
                    <div class="detalle-label">Fecha de registro:</div>
                    <div class="detalle-valor">📅 <?php echo date('d/m/Y H:i', strtotime($contacto['created_at'])); ?></div>
                </div>
                
                <div style="margin-top: 2rem;">
                    <a href="index.php" class="btn">Volver</a>
                    <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-warning">Editar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>