<?php
require 'db.php';

// Obtener membresías para el desplegable
$stmt = $pdo->query("SELECT * FROM membresias");
$membresias = $stmt->fetchAll();

$categorias = ['Musculación', 'Cardio', 'Yoga', 'Crossfit', 'Natación'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $id_membresia = $_POST['id_membresia'];
    $categoria = $_POST['categoria'];

    $sql = "INSERT INTO miembros (nombre, id_membresia, categoria) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $id_membresia, $categoria]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Miembro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Nuevo Miembro</h1>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </div>

        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre del Miembro</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Membresía</label>
                    <div class="d-flex gap-2">
                        <select name="id_membresia" class="form-select" required>
                            <option value="">Seleccione una membresía</option>
                            <?php foreach ($membresias as $mb): ?>
                                <option value="<?= $mb['id'] ?>"><?= htmlspecialchars($mb['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <a href="nuevoMembresia.php" class="btn btn-outline-warning">Añadir Membresía</a>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat ?>"><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Guardar Miembro</button>
            </form>
        </div>
    </div>
</body>
</html>
