<?php
// admin/ventas/editar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id_venta = $_GET['id'];

// Obtener información de la venta
$stmt_venta = $conn->prepare("
    SELECT * FROM venta 
    WHERE id_venta = :id_venta
");
$stmt_venta->bindParam(':id_venta', $id_venta);
$stmt_venta->execute();
$venta = $stmt_venta->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    header("Location: listar.php");
    exit();
}

// Obtener clientes registrados
$stmt_clientes = $conn->prepare("SELECT id_cliente, nombre, apellido FROM cliente ORDER BY apellido");
$stmt_clientes->execute();
$clientes = $stmt_clientes->fetchAll(PDO::FETCH_ASSOC);

// Obtener empleados
$stmt_empleados = $conn->prepare("SELECT id_empleado, nombre, apellido FROM empleado ORDER BY apellido");
$stmt_empleados->execute();
$empleados = $stmt_empleados->fetchAll(PDO::FETCH_ASSOC);

// Obtener productos disponibles
$stmt_productos = $conn->prepare("
    SELECT p.id_producto, p.nombre, p.precio_unitario, p.stock 
    FROM producto p
    ORDER BY p.nombre
");
$stmt_productos->execute();
$productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);

// Obtener productos de la venta actual
$stmt_detalles = $conn->prepare("
    SELECT dv.*, p.nombre AS producto_nombre, p.precio_unitario
    FROM detalle_venta dv
    JOIN producto p ON dv.id_producto = p.id_producto
    WHERE dv.id_venta = :id_venta
");
$stmt_detalles->bindParam(':id_venta', $id_venta);
$stmt_detalles->execute();
$detalles = $stmt_detalles->fetchAll(PDO::FETCH_ASSOC);

// Preparar productos para el JavaScript
$productos_venta = [];
foreach ($detalles as $detalle) {
    $productos_venta[] = [
        'id' => $detalle['id_producto'],
        'nombre' => $detalle['producto_nombre'],
        'precio' => $detalle['precio_unitario'],
        'cantidad' => $detalle['cantidad']
    ];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $id_cliente = $_POST['id_cliente'] ?: null;
    $id_empleado = $_POST['id_empleado'];
    $metodo_pago = $_POST['metodo_pago'];
    $productos_nuevos = json_decode($_POST['productos_venta'], true);
    
    try {
        $conn->beginTransaction();
        
        // 1. Devolver stock de productos originales
        foreach ($detalles as $detalle) {
            $stmt_devolver = $conn->prepare("
                UPDATE producto 
                SET stock = stock + :cantidad 
                WHERE id_producto = :id_producto
            ");
            $stmt_devolver->bindParam(':cantidad', $detalle['cantidad']);
            $stmt_devolver->bindParam(':id_producto', $detalle['id_producto']);
            $stmt_devolver->execute();
        }
        
        // 2. Eliminar detalles antiguos
        $stmt_eliminar = $conn->prepare("
            DELETE FROM detalle_venta 
            WHERE id_venta = :id_venta
        ");
        $stmt_eliminar->bindParam(':id_venta', $id_venta);
        $stmt_eliminar->execute();
        
        // 3. Actualizar información básica de la venta
        $stmt_venta = $conn->prepare("
            UPDATE venta SET 
                fecha = :fecha,
                id_cliente = :id_cliente,
                id_empleado = :id_empleado,
                metodo_pago = :metodo_pago
            WHERE id_venta = :id_venta
        ");
        $stmt_venta->bindParam(':fecha', $fecha);
        $stmt_venta->bindParam(':id_cliente', $id_cliente);
        $stmt_venta->bindParam(':id_empleado', $id_empleado);
        $stmt_venta->bindParam(':metodo_pago', $metodo_pago);
        $stmt_venta->bindParam(':id_venta', $id_venta);
        $stmt_venta->execute();
        
        $total_venta = 0;
        
        // 4. Agregar nuevos detalles y descontar stock
        foreach ($productos_nuevos as $producto) {
            // Insertar detalle
            $stmt_detalle = $conn->prepare("
                INSERT INTO detalle_venta 
                (cantidad, id_venta, id_producto) 
                VALUES 
                (:cantidad, :id_venta, :id_producto)
            ");
            $stmt_detalle->bindParam(':cantidad', $producto['cantidad']);
            $stmt_detalle->bindParam(':id_venta', $id_venta);
            $stmt_detalle->bindParam(':id_producto', $producto['id']);
            $stmt_detalle->execute();
            
            // Actualizar stock
            $stmt_stock = $conn->prepare("
                UPDATE producto 
                SET stock = stock - :cantidad 
                WHERE id_producto = :id_producto
            ");
            $stmt_stock->bindParam(':cantidad', $producto['cantidad']);
            $stmt_stock->bindParam(':id_producto', $producto['id']);
            $stmt_stock->execute();
            
            // Calcular total
            $total_venta += $producto['precio'] * $producto['cantidad'];
        }
        
        // 5. Actualizar total de la venta
        $stmt_total = $conn->prepare("
            UPDATE venta 
            SET total = :total 
            WHERE id_venta = :id_venta
        ");
        $stmt_total->bindParam(':total', $total_venta);
        $stmt_total->bindParam(':id_venta', $id_venta);
        $stmt_total->execute();
        
        $conn->commit();
        
        $_SESSION['success'] = "Venta actualizada correctamente";
        header("Location: listar.php");
        exit();
    } catch (PDOException $e) {
        $conn->rollBack();
        $error = "Error al actualizar la venta: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Editar Venta #<?= $venta['id_venta'] ?></h1>
        </div>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form id="formVenta" method="POST">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" 
                               value="<?= htmlspecialchars($venta['fecha']) ?>" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="id_cliente" class="form-label">Cliente</label>
                        <select class="form-select" id="id_cliente" name="id_cliente">
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?= $cliente['id_cliente'] ?>" 
                                    <?= $venta['id_cliente'] == $cliente['id_cliente'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cliente['apellido']) ?>, <?= htmlspecialchars($cliente['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="id_empleado" class="form-label">Empleado</label>
                        <select class="form-select" id="id_empleado" name="id_empleado" required>
                            <option value="">Seleccione un empleado</option>
                            <?php foreach ($empleados as $empleado): ?>
                                <option value="<?= $empleado['id_empleado'] ?>" 
                                    <?= $venta['id_empleado'] == $empleado['id_empleado'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($empleado['apellido']) ?>, <?= htmlspecialchars($empleado['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="metodo_pago" class="form-label">Método de Pago</label>
                        <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                            <option value="Efectivo" <?= $venta['metodo_pago'] == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
                            <option value="Tarjeta" <?= $venta['metodo_pago'] == 'Tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
                            <option value="Transferencia" <?= $venta['metodo_pago'] == 'Transferencia' ? 'selected' : '' ?>>Transferencia</option>
                        </select>
                    </div>
                </div>
                
                <h5 class="mb-3">Productos</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <select class="form-select" id="selectProducto">
                            <option value="">Seleccione un producto</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?= $producto['id_producto'] ?>" 
                                        data-precio="<?= $producto['precio_unitario'] ?>"
                                        data-stock="<?= $producto['stock'] ?>">
                                    <?= htmlspecialchars($producto['nombre']) ?> - 
                                    $<?= number_format($producto['precio_unitario'], 2) ?> - 
                                    Stock: <?= $producto['stock'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control" id="cantidad" min="1" value="1" placeholder="Cantidad">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-100" id="btnAgregar">
                            <i class="bi bi-plus"></i> Agregar
                        </button>
                    </div>
                </div>
                
                <div class="table-responsive mb-4">
                    <table class="table" id="tablaProductos">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio Unitario</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Productos se agregarán aquí dinámicamente -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th id="totalVenta">$<?= number_format($venta['total'], 2) ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <input type="hidden" name="productos_venta" id="productosVenta" value='<?= json_encode($productos_venta) ?>'>
                
                <div class="d-flex justify-content-between">
                    <a href="listar.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="bi bi-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar con los productos de la venta
    const productosSeleccionados = <?= json_encode($productos_venta) ?>;
    const selectProducto = document.getElementById('selectProducto');
    const cantidadInput = document.getElementById('cantidad');
    const btnAgregar = document.getElementById('btnAgregar');
    const tablaProductos = document.getElementById('tablaProductos').getElementsByTagName('tbody')[0];
    const totalVenta = document.getElementById('totalVenta');
    const productosVenta = document.getElementById('productosVenta');
    const btnGuardar = document.getElementById('btnGuardar');
    
    // Renderizar tabla inicial
    renderizarTabla();
    
    // Función para actualizar el total
    function actualizarTotal() {
        let total = 0;
        productosSeleccionados.forEach(item => {
            total += item.precio * item.cantidad;
        });
        totalVenta.textContent = '$' + total.toFixed(2);
        productosVenta.value = JSON.stringify(productosSeleccionados);
        btnGuardar.disabled = productosSeleccionados.length === 0;
    }
    
    // Agregar producto
    btnAgregar.addEventListener('click', function() {
        const productoId = selectProducto.value;
        const productoTexto = selectProducto.options[selectProducto.selectedIndex].text.split(' - ')[0];
        const precio = parseFloat(selectProducto.options[selectProducto.selectedIndex].dataset.precio);
        const stock = parseInt(selectProducto.options[selectProducto.selectedIndex].dataset.stock);
        const cantidad = parseInt(cantidadInput.value);
        
        if (!productoId) {
            alert('Seleccione un producto');
            return;
        }
        
        if (isNaN(cantidad) || cantidad < 1) {
            alert('Ingrese una cantidad válida');
            return;
        }
        
        if (cantidad > stock) {
            alert('No hay suficiente stock disponible');
            return;
        }
        
        // Verificar si el producto ya está agregado
        const index = productosSeleccionados.findIndex(item => item.id == productoId);
        
        if (index !== -1) {
            // Actualizar cantidad si ya existe
            productosSeleccionados[index].cantidad += cantidad;
        } else {
            // Agregar nuevo producto
            productosSeleccionados.push({
                id: productoId,
                nombre: productoTexto,
                precio: precio,
                cantidad: cantidad
            });
        }
        
        // Renderizar tabla
        renderizarTabla();
    });
    
    // Renderizar tabla de productos
    function renderizarTabla() {
        tablaProductos.innerHTML = '';
        
        productosSeleccionados.forEach((item, index) => {
            const row = tablaProductos.insertRow();
            
            const cellNombre = row.insertCell(0);
            cellNombre.textContent = item.nombre;
            
            const cellPrecio = row.insertCell(1);
            cellPrecio.textContent = '$' + item.precio.toFixed(2);
            
            const cellCantidad = row.insertCell(2);
            cellCantidad.textContent = item.cantidad;
            
            const cellSubtotal = row.insertCell(3);
            cellSubtotal.textContent = '$' + (item.precio * item.cantidad).toFixed(2);
            
            const cellAcciones = row.insertCell(4);
            const btnEliminar = document.createElement('button');
            btnEliminar.className = 'btn btn-sm btn-outline-danger';
            btnEliminar.innerHTML = '<i class="bi bi-trash"></i>';
            btnEliminar.onclick = function() {
                productosSeleccionados.splice(index, 1);
                renderizarTabla();
            };
            cellAcciones.appendChild(btnEliminar);
        });
        
        actualizarTotal();
    }
    
    // Validar formulario antes de enviar
    document.getElementById('formVenta').addEventListener('submit', function(e) {
        if (productosSeleccionados.length === 0) {
            e.preventDefault();
            alert('Debe agregar al menos un producto');
        }
    });
});
</script>

<?php
require_once '../../includes/footer.php';
?>