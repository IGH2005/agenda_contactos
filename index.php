<?php
// index.php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Consulta segura con sentencia preparada
$query = "SELECT id, nombre, apellido, telefono, foto FROM contactos ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$contactos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Agenda de Contactos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <?php include 'includes/menu.php'; ?>
        
        <div class="content">
            <h1>Mis Contactos</h1>
            
            <?php if (isset($_GET['mensaje'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['mensaje']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (count($contactos) > 0): ?>
                <div class="contactos-grid">
                    <?php foreach ($contactos as $contacto): ?>
                        <div class="contact-card">
                            <img src="uploads/<?php echo htmlspecialchars($contacto['foto']); ?>" 
                                alt="Foto de <?php echo htmlspecialchars($contacto['nombre']); ?>"
                                class="contact-foto">
                            <div class="contact-info">
                                <div class="contact-nombre">
                                    <?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?>
                                </div>
                                <div class="contact-telefono">
                                    📞 <?php echo htmlspecialchars($contacto['telefono']); ?>
                                </div>
                                <div class="contact-acciones">
                                    <a href="ver.php?id=<?php echo $contacto['id']; ?>" class="btn btn-primary">👁️ Ver</a>
                                    <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-warning">✏️ Editar</a>
                                    <form action="eliminar.php" method="POST" style="display: inline;" 
      									  onsubmit="return confirm('¿Estás seguro de eliminar este contacto?')">
                                        <input type="hidden" name="id" value="<?php echo $contacto['id']; ?>">
                                        <button type="submit" class="btn btn-danger">🗑️ Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-error">
                    No hay contactos registrados. <a href="crear.php">Crea tu primer contacto</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>