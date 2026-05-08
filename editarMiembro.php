<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Obtener datos del miembro
$stmt = $pdo->prepare("SELECT * FROM miembros WHERE id = ?");
$stmt->execute([$id]);
$miembro = $stmt->fetch();

if (!$miembro) {
    header('Location: index.php');
    exit;
}

// Obtener membresías para el desplegable
$stmt = $pdo->query("SELECT * FROM membresias");
$membresias = $stmt->fetchAll();

$categorias = ['Musculación', 'Cardio', 'Yoga', 'Crossfit', 'Natación'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $id_membresia = $_POST['id_membresia'];
    $categoria = $_POST['categoria'];

    $sql = "UPDATE miembros SET nombre = ?, id_membresia = ?, categoria = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $id_membresia, $categoria, $id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Miembro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Editar Miembro</h1>
            <div class="header-buttons">
                <a href="index.php" class="btn btn-secondary">Volver</a>
                <a href="borrarMiembro.php?id=<?= $id ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas borrar este miembro?')">Borrar</a>
            </div>
        </div>

        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre del Miembro</label>
                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($miembro['nombre']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Membresía</label>
                    <div class="d-flex gap-2">
                        <select name="id_membresia" class="form-select" required>
                            <option value="">Seleccione una membresía</option>
                            <?php foreach ($membresias as $mb): ?>
                                <option value="<?= $mb['id'] ?>" <?= $mb['id'] == $miembro['id_membresia'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($mb['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <a href="nuevoMembresia.php" class="btn btn-outline-warning">Añadir Membresía</a>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat ?>" <?= $cat == $miembro['categoria'] ? 'selected' : '' ?>>
                                <?= $cat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Miembro</button>
            </form>
        </div>
    </div>
</body>
</html>
