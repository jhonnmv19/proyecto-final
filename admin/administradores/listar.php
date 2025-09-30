<?php
// admin/administradores/listar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Verificar si el usuario actual es superadmin
$es_superadmin = $_SESSION['admin_id'] == 1; // Asumiendo que el ID 1 es el superadmin

// Consulta para obtener todos los administradores
$stmt = $conn->prepare("SELECT * FROM administrador ORDER BY id_admin");
$stmt->execute();
$administradores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 col-md-6">
            <h1 class="h3 mb-0">Gestión de Administradores</h1>
        </div>
        <?php if ($es_superadmin): ?>
        <div class="col-12 col-md-6 text-md-end">
            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Administrador
            </a>
        </div>
        <?php endif; ?>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($administradores as $admin): ?>
                        <tr>
                            <td><?= $admin['id_admin'] ?></td>
                            <td><?= htmlspecialchars($admin['usuario']) ?></td>
                            <td><?= htmlspecialchars($admin['nombre']) ?></td>
                            <td><?= htmlspecialchars($admin['apellido']) ?></td>
                            <td><?= htmlspecialchars($admin['email']) ?></td>
                            <td><?= htmlspecialchars($admin['telefono']) ?></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <?php if ($es_superadmin || $_SESSION['admin_id'] == $admin['id_admin']): ?>
                                    <a href="editar.php?id=<?= $admin['id_admin'] ?>" 
                                       class="btn btn-sm btn-outline-warning"
                                       data-bs-toggle="tooltip"
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($es_superadmin && $admin['id_admin'] != 1 && $admin['id_admin'] != $_SESSION['admin_id']): ?>
                                    <a href="eliminar.php?id=<?= $admin['id_admin'] ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('¿Estás seguro de eliminar este administrador?')"
                                       data-bs-toggle="tooltip"
                                       title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php endif; ?>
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