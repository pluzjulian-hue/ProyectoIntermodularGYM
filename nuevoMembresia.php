<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $cuota = $_POST['cuota'];

    $sql = "INSERT INTO membresias (nombre, cuota) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $cuota]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Membresía</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Nueva Membresía</h1>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </div>

        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Membresía</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Premium, Estándar" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cuota Mensual (€)</label>
                    <input type="number" step="0.01" name="cuota" class="form-control" placeholder="0.00" required>
                </div>
                <button type="submit" class="btn btn-primary">Guardar Membresía</button>
            </form>
        </div>
    </div>
</body>
</html>
