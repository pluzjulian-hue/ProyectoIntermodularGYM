<?php
require 'db.php';

$stmt = $pdo->query("SELECT m.*, mb.nombre AS membresia_nombre 
                     FROM miembros m 
                     LEFT JOIN membresias mb ON m.id_membresia = mb.id 
                     ORDER BY m.nombre ASC");
$miembros = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM membresias ORDER BY nombre ASC");
$membresias = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gimnasio - Listado de Miembros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Gestión del Gimnasio</h1>
            <div class="header-buttons">
                <a href="nuevoMiembro.php" class="btn btn-primary">Nuevo Miembro</a>
                <a href="nuevoMembresia.php" class="btn btn-primary">Nueva Membresía</a>
            </div>
        </div>

        <div class="card p-4">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Membresía</th>
                        <th>Categoría</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($miembros as $miembro): ?>
                    <tr>
                        <td><?= htmlspecialchars($miembro['nombre']) ?></td>
                        <td><?= htmlspecialchars($miembro['membresia_nombre'] ?? 'Sin asignar') ?></td>
                        <td><?= htmlspecialchars($miembro['categoria']) ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-info text-white" onclick="showDetails('<?= addslashes($miembro['nombre']) ?>', '<?= addslashes($miembro['membresia_nombre'] ?? 'Sin asignar') ?>', '<?= addslashes($miembro['categoria']) ?>', '<?= $miembro['fecha_registro'] ?>')">Ver</button>
                            <a href="editarMiembro.php?id=<?= $miembro['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="borrarMiembro.php?id=<?= $miembro['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este miembro?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
            <h1>Membresías Disponibles</h1>
        </div>

        <div class="card p-4 mb-5">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Cuota Mensual</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($membresias as $mb): ?>
                    <tr>
                        <td><?= htmlspecialchars($mb['nombre']) ?></td>
                        <td><?= htmlspecialchars($mb['cuota']) ?> €</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-info text-white" onclick="showMembresia('<?= addslashes($mb['nombre']) ?>', '<?= $mb['cuota'] ?>')">Ver</button>
                            <a href="editarMembresia.php?id=<?= $mb['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="borrarMembresia.php?id=<?= $mb['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta membresía?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de Bienvenida -->
    <div id="welcomeModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); backdrop-filter: blur(12px); z-index: 9999; display: flex; align-items: center; justify-content: center;">
        <div class="card text-center p-5" style="max-width: 500px; border: 1px solid var(--primary); border-radius: 24px; animation: modalIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);">
            <div class="card-body">
                <div class="mb-4">
                    <h1 style="font-size: 3rem; margin-bottom: 0;">🏋️‍♂️</h1>
                    <h2 class="mt-3">Gimnasio Pro-Elite</h2>
                    <p class="text-muted">Sistema de Gestión de Alto Rendimiento</p>
                </div>
                <p class="mb-4">Bienvenido al panel administrativo. Hemos actualizado la interfaz para una mejor experiencia de usuario.</p>
                <button type="button" class="btn btn-primary btn-lg w-100" onclick="document.getElementById('welcomeModal').style.display='none'">Acceder a los Datos</button>
            </div>
        </div>
    </div>

    <!-- Modal de Detalles -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title" id="modalTitle" style="color: var(--primary);">Detalles</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Contenido dinámico -->
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showDetails(nombre, membresia, categoria, fecha) {
            document.getElementById('modalTitle').innerText = 'Ficha de Miembro';
            document.getElementById('modalBody').innerHTML = `
                <div class="p-3">
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase">Nombre Completo</label>
                        <div class="h5">${nombre}</div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="text-muted small text-uppercase">Membresía</label>
                            <div><span class="badge bg-warning text-dark">${membresia}</span></div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="text-muted small text-uppercase">Categoría</label>
                            <div>${categoria}</div>
                        </div>
                    </div>
                    <div>
                        <label class="text-muted small text-uppercase">Fecha de Alta</label>
                        <div>${fecha}</div>
                    </div>
                </div>
            `;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        }

        function showMembresia(nombre, cuota) {
            document.getElementById('modalTitle').innerText = 'Información de Plan';
            document.getElementById('modalBody').innerHTML = `
                <div class="p-3 text-center">
                    <div class="display-6 mb-2" style="color: var(--primary); font-weight: 600;">${nombre}</div>
                    <div class="h3 mb-4">${cuota} € <span class="fs-6 text-muted">/ mes</span></div>
                    <p class="text-muted">Acceso completo a todas las instalaciones según los términos del contrato ${nombre}.</p>
                </div>
            `;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        }
    </script>
</body>
</html>
