<?php
// admin/ventas/listar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Consulta para obtener ventas con información de cliente y empleado
$stmt = $conn->prepare("
    SELECT v.*, 
        c.nombre AS cliente_nombre, 
        c.apellido AS cliente_apellido,
        e.nombre AS empleado_nombre,
        e.apellido AS empleado_apellido
    FROM venta v
    LEFT JOIN cliente c ON v.id_cliente = c.id_cliente
    LEFT JOIN empleado e ON v.id_empleado = e.id_empleado
    ORDER BY v.fecha DESC, v.id_venta DESC
");
$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 col-md-6">
            <h1 class="h3 mb-0">Gestión de Ventas</h1>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Venta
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
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Empleado</th>
                            <th>Total</th>
                            <th>Método Pago</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $venta): ?>
                        <tr>
                            <td><?= $venta['id_venta'] ?></td>
                            <td><?= date('d/m/Y', strtotime($venta['fecha'])) ?></td>
                            <td>
                                <?= htmlspecialchars($venta['cliente_nombre'] ?? 'N/A') ?> 
                                <?= htmlspecialchars($venta['cliente_apellido'] ?? '') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($venta['empleado_nombre'] ?? 'N/A') ?> 
                                <?= htmlspecialchars($venta['empleado_apellido'] ?? '') ?>
                            </td>
                            <td>$<?= number_format($venta['total'], 2) ?></td>
                            <td><?= htmlspecialchars($venta['metodo_pago']) ?></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="detalle.php?id=<?= $venta['id_venta'] ?>" 
                                    class="btn btn-sm btn-outline-info"
                                    data-bs-toggle="tooltip"
                                    title="Ver Detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="editar.php?id=<?= $venta['id_venta'] ?>" 
                                    class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="tooltip"
                                    title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= $venta['id_venta'] ?>" 
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Estás seguro de eliminar esta venta?')"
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