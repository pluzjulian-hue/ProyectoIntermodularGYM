<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Obtener datos de la membresía
$stmt = $pdo->prepare("SELECT * FROM membresias WHERE id = ?");
$stmt->execute([$id]);
$membresia = $stmt->fetch();

if (!$membresia) {
    header('Location: index.php');
    exit;
}

// Obtener miembros asociados a esta membresía
$stmt = $pdo->prepare("SELECT nombre, fecha_registro, categoria FROM miembros WHERE id_membresia = ? ORDER BY nombre ASC");
$stmt->execute([$id]);
$miembros_asociados = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $cuota = $_POST['cuota'];

    $sql = "UPDATE membresias SET nombre = ?, cuota = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $cuota, $id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Membresía</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Editar Membresía: <?= htmlspecialchars($membresia['nombre']) ?></h1>
            <div class="header-buttons">
                <a href="index.php" class="btn btn-secondary">Volver</a>
                <a href="borrarMembresia.php?id=<?= $id ?>" class="btn btn-danger" onclick="return confirm('¿Borrar esta membresía? Los miembros asociados se quedarán sin membresía.')">Borrar</a>
            </div>
        </div>

        <div class="card p-4 mb-5">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Membresía</label>
                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($membresia['nombre']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cuota Mensual (€)</label>
                    <input type="number" step="0.01" name="cuota" class="form-control" value="<?= htmlspecialchars($membresia['cuota']) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Membresía</button>
            </form>
        </div>

        <h3>Miembros inscritos en esta membresía</h3>
        <div class="card p-4">
            <?php if (count($miembros_asociados) > 0): ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Fecha de Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($miembros_asociados as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nombre']) ?></td>
                            <td><?= htmlspecialchars($m['categoria']) ?></td>
                            <td><?= htmlspecialchars($m['fecha_registro']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No hay miembros inscritos en esta membresía actualmente.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
