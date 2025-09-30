<?php
// admin/ventas/detalle.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id_venta = $_GET['id'];

// Obtener información de la venta
$stmt_venta = $conn->prepare("
    SELECT v.*, 
        c.nombre AS cliente_nombre, 
        c.apellido AS cliente_apellido,
        e.nombre AS empleado_nombre,
        e.apellido AS empleado_apellido
    FROM venta v
    LEFT JOIN cliente c ON v.id_cliente = c.id_cliente
    LEFT JOIN empleado e ON v.id_empleado = e.id_empleado
    WHERE v.id_venta = :id_venta
");
$stmt_venta->bindParam(':id_venta', $id_venta);
$stmt_venta->execute();
$venta = $stmt_venta->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    header("Location: listar.php");
    exit();
}

// Obtener detalles de la venta
$stmt_detalles = $conn->prepare("
    SELECT dv.*, p.nombre AS producto_nombre, p.precio_unitario
    FROM detalle_venta dv
    JOIN producto p ON dv.id_producto = p.id_producto
    WHERE dv.id_venta = :id_venta
");
$stmt_detalles->bindParam(':id_venta', $id_venta);
$stmt_detalles->execute();
$detalles = $stmt_detalles->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Detalle de Venta #<?= $venta['id_venta'] ?></h1>
            <a href="listar.php" class="btn btn-sm btn-secondary mt-2">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Información de la Venta</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($venta['fecha'])) ?></p>
                    <p><strong>Método de Pago:</strong> <?= htmlspecialchars($venta['metodo_pago']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Cliente:</strong> 
                        <?= htmlspecialchars($venta['cliente_nombre'] ?? 'N/A') ?> 
                        <?= htmlspecialchars($venta['cliente_apellido'] ?? '') ?>
                    </p>
                    <p><strong>Empleado:</strong> 
                        <?= htmlspecialchars($venta['empleado_nombre'] ?? 'N/A') ?> 
                        <?= htmlspecialchars($venta['empleado_apellido'] ?? '') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Productos</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                        <tr>
                            <td><?= htmlspecialchars($detalle['producto_nombre']) ?></td>
                            <td>$<?= number_format($detalle['precio_unitario'], 2) ?></td>
                            <td><?= $detalle['cantidad'] ?></td>
                            <td>$<?= number_format($detalle['precio_unitario'] * $detalle['cantidad'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total:</th>
                            <th>$<?= number_format($venta['total'], 2) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../../includes/footer.php';
?>