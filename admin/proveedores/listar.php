<?php
// admin/proveedores/listar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Consulta para obtener todos los proveedores
$stmt = $conn->prepare("SELECT * FROM proveedor ORDER BY id_proveedor asc");
$stmt->execute();
$proveedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 col-md-6">
            <h1 class="h3 mb-0">Gestión de Proveedores</h1>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Proveedor
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Email</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td><?= $proveedor['id_proveedor'] ?></td>
                            <td><?= htmlspecialchars($proveedor['nombre']) ?></td>
                            <td><?= htmlspecialchars($proveedor['telefono']) ?></td>
                            <td><?= htmlspecialchars($proveedor['direccion']) ?></td>
                            <td><?= htmlspecialchars($proveedor['email']) ?></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="editar.php?id=<?= $proveedor['id_proveedor'] ?>" 
                                    class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="tooltip"
                                    title="Editar">
                                    <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= $proveedor['id_proveedor'] ?>" 
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Estás seguro de eliminar este proveedor?')"
                                    data-bs-toggle="tooltip"
                                    title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../../includes/footer.php';
?>