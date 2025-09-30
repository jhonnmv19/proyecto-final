<?php
// admin/productos/listar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Consulta para obtener productos con información de categoría y proveedor
$stmt = $conn->prepare("
    SELECT p.*, c.nombre AS categoria_nombre, pr.nombre AS proveedor_nombre 
    FROM producto p
    LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
    LEFT JOIN proveedor pr ON p.id_proveedor = pr.id_proveedor
    ORDER BY p.id_producto ASC
");
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consulta para el filtro de categorías
$stmt_categorias = $conn->prepare("SELECT id_categoria, nombre FROM categoria");
$stmt_categorias->execute();
$categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

// Consulta para el filtro de proveedores
$stmt_proveedores = $conn->prepare("SELECT id_proveedor, nombre FROM proveedor");
$stmt_proveedores->execute();
$proveedores = $stmt_proveedores->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 col-md-6">
            <h1 class="h3 mb-0">Gestión de Productos</h1>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" id="categoria" name="categoria">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>" <?= (isset($_GET['categoria']) && $_GET['categoria'] == $cat['id_categoria'] ? 'selected' : '' )?>>
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="proveedor" class="form-label">Proveedor</label>
                    <select class="form-select" id="proveedor" name="proveedor">
                        <option value="">Todos</option>
                        <?php foreach ($proveedores as $prov): ?>
                            <option value="<?= $prov['id_proveedor'] ?>" <?= (isset($_GET['proveedor']) && $_GET['proveedor'] == $prov['id_proveedor'] ? 'selected' : '' )?>>
                                <?= htmlspecialchars($prov['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-funnel"></i> Filtrar
                    </button>
                    <a href="listar.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                    </a>
                </div>
            </form>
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
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Categoría</th>
                            <th>Proveedor</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= $producto['id_producto'] ?></td>
                            <td><?= htmlspecialchars($producto['nombre']) ?></td>
                            <td><?= htmlspecialchars($producto['descripcion']) ?></td>
                            <td>$<?= number_format($producto['precio_unitario'], 2) ?></td>
                            <td>
                                <span class="badge <?= $producto['stock'] > 10 ? 'bg-success' : 'bg-warning' ?>">
                                    <?= $producto['stock'] ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría') ?></td>
                            <td><?= htmlspecialchars($producto['proveedor_nombre'] ?? 'Sin proveedor') ?></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="editar.php?id=<?= $producto['id_producto'] ?>" 
                                    class="btn btn-sm btn-outline-warning" 
                                    data-bs-toggle="tooltip" 
                                    title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= $producto['id_producto'] ?>" 
                                    class="btn btn-sm btn-outline-danger" 
                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')"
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