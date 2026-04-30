<?php
// editar.php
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
    <title>Editar Contacto - Mi Agenda</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <?php include 'includes/menu.php'; ?>
        
        <div class="content">
            <h1>✏️ Editar Contacto</h1>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form action="actualizar.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $contacto['id']; ?>">
                
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required maxlength="50"
                        value="<?php echo htmlspecialchars($contacto['nombre']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="apellido">Apellido *</label>
                    <input type="text" id="apellido" name="apellido" required maxlength="50"
                        value="<?php echo htmlspecialchars($contacto['apellido']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono *</label>
                    <input type="tel" id="telefono" name="telefono" required pattern="[0-9+\-\(\)\s]+"
                        value="<?php echo htmlspecialchars($contacto['telefono']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($contacto['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="foto">Foto de perfil</label>
                    <img src="uploads/<?php echo htmlspecialchars($contacto['foto']); ?>" 
                        alt="Foto actual" style="max-width: 100px; margin-bottom: 10px;">
                    <input type="file" id="foto" name="foto" accept="image/*">
                    <small>Dejar en blanco para mantener la foto actual. Formatos: JPG, PNG, GIF. Máx: 2MB</small>
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <textarea id="direccion" name="direccion" rows="3"><?php echo htmlspecialchars($contacto['direccion']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="notas">Notas</label>
                    <textarea id="notas" name="notas" rows="3"><?php echo htmlspecialchars($contacto['notas']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">💾 Actualizar Contacto</button>
                    <a href="index.php" class="btn">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>