<?php
// admin/productos/editar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

// Obtener el producto a editar
$stmt = $conn->prepare("SELECT * FROM producto WHERE id_producto = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: listar.php");
    exit();
}

// Obtener categorías para el select
$stmt_cat = $conn->prepare("SELECT id_categoria, nombre FROM categoria ORDER BY nombre");
$stmt_cat->execute();
$categorias = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

// Obtener proveedores para el select
$stmt_prov = $conn->prepare("SELECT id_proveedor, nombre FROM proveedor ORDER BY nombre");
$stmt_prov->execute();
$proveedores = $stmt_prov->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_categoria = $_POST['id_categoria'] ?: null;
    $id_proveedor = $_POST['id_proveedor'] ?: null;
    
    try {
        $stmt = $conn->prepare("UPDATE producto SET 
                            nombre = :nombre,
                            descripcion = :descripcion,
                            precio_unitario = :precio,
                            stock = :stock,
                            id_categoria = :id_categoria,
                            id_proveedor = :id_proveedor
                            WHERE id_producto = :id");
        
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->bindParam(':id_proveedor', $id_proveedor);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Producto actualizado correctamente";
            header("Location: listar.php");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error al actualizar el producto: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Editar Producto</h1>
        </div>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                            value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" 
                            value="<?= htmlspecialchars($producto['descripcion']) ?>" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="precio" class="form-label">Precio Unitario</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="precio" name="precio" 
                                step="0.01" min="0" value="<?= $producto['precio_unitario'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="stock" class="form-label">Stock Disponible</label>
                        <input type="number" class="form-control" id="stock" name="stock" 
                            min="0" value="<?= $producto['stock'] ?>" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="id_categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="id_categoria" name="id_categoria">
                            <option value="">Seleccione una categoría</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>" 
                                    <?= $producto['id_categoria'] == $cat['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="id_proveedor" class="form-label">Proveedor</label>
                        <select class="form-select" id="id_proveedor" name="id_proveedor">
                            <option value="">Seleccione un proveedor</option>
                            <?php foreach ($proveedores as $prov): ?>
                                <option value="<?= $prov['id_proveedor'] ?>" 
                                    <?= $producto['id_proveedor'] == $prov['id_proveedor'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($prov['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-12 d-flex justify-content-between">
                        <a href="listar.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once '../../includes/footer.php';
?>