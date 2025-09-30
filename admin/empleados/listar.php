<?php
// admin/empleados/listar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Consulta para obtener todos los empleados ordenados por id nombre y apellido
$stmt = $conn->prepare("SELECT * FROM empleado ORDER BY id_empleado, apellido, nombre asc");
$stmt->execute();
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 col-md-6">
            <h1 class="h3 mb-0">Gestión de Empleados</h1>
            <p class="text-muted">Listado ordenado por ID</p>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Empleado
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
                            <th>Apellido</th>
                            <th>Nombre</th>
                            <th>Cargo</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Salario</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($empleados as $empleado): ?>
                        <tr>
                            <td><?= $empleado['id_empleado'] ?></td>
                            <td><?= htmlspecialchars($empleado['apellido']) ?></td>
                            <td><?= htmlspecialchars($empleado['nombre']) ?></td>
                            <td><?= htmlspecialchars($empleado['cargo']) ?></td>
                            <td><?= htmlspecialchars($empleado['telefono']) ?></td>
                            <td><?= htmlspecialchars($empleado['email']) ?></td>
                            <td>$<?= number_format($empleado['salario'], 2) ?></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="editar.php?id=<?= $empleado['id_empleado'] ?>" 
                                    class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="tooltip"
                                    title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= $empleado['id_empleado'] ?>" 
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Estás seguro de eliminar este empleado?')"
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