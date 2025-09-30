<?php
// admin/ventas/crear.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Obtener clientes y empleados para selects
$stmt_clientes = $conn->prepare("SELECT id_cliente, nombre, apellido FROM cliente ORDER BY apellido");
$stmt_clientes->execute();
$clientes = $stmt_clientes->fetchAll(PDO::FETCH_ASSOC);

$stmt_empleados = $conn->prepare("SELECT id_empleado, nombre, apellido FROM empleado ORDER BY apellido");
$stmt_empleados->execute();
$empleados = $stmt_empleados->fetchAll(PDO::FETCH_ASSOC);

$stmt_productos = $conn->prepare("SELECT id_producto, nombre, precio_unitario, stock FROM producto ORDER BY nombre");
$stmt_productos->execute();
$productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $id_cliente = $_POST['id_cliente'] ?: null;
    $id_empleado = $_POST['id_empleado'];
    $metodo_pago = $_POST['metodo_pago'];
    $productos_venta = json_decode($_POST['productos_venta'], true);
    
    try {
        $conn->beginTransaction();
        
        // Insertar la venta
        $stmt_venta = $conn->prepare("INSERT INTO venta 
                                    (fecha, total, metodo_pago, id_cliente, id_empleado) 
                                    VALUES 
                                    (:fecha, 0, :metodo_pago, :id_cliente, :id_empleado)");
        $stmt_venta->bindParam(':fecha', $fecha);
        $stmt_venta->bindParam(':metodo_pago', $metodo_pago);
        $stmt_venta->bindParam(':id_cliente', $id_cliente);
        $stmt_venta->bindParam(':id_empleado', $id_empleado);
        $stmt_venta->execute();
        
        $id_venta = $conn->lastInsertId();
        $total_venta = 0;
        
        // Insertar detalles de venta y actualizar stock
        foreach ($productos_venta as $item) {
            $stmt_detalle = $conn->prepare("INSERT INTO detalle_venta 
                                        (cantidad, id_venta, id_producto) 
                                        VALUES 
                                        (:cantidad, :id_venta, :id_producto)");
            $stmt_detalle->bindParam(':cantidad', $item['cantidad']);
            $stmt_detalle->bindParam(':id_venta', $id_venta);
            $stmt_detalle->bindParam(':id_producto', $item['id']);
            $stmt_detalle->execute();
            
            // Actualizar stock
            $stmt_stock = $conn->prepare("UPDATE producto SET stock = stock - :cantidad 
                                         WHERE id_producto = :id_producto");
            $stmt_stock->bindParam(':cantidad', $item['cantidad']);
            $stmt_stock->bindParam(':id_producto', $item['id']);
            $stmt_stock->execute();
            
            // Calcular total
            $total_venta += $item['precio'] * $item['cantidad'];
        }
        
        // Actualizar total de la venta
        $stmt_total = $conn->prepare("UPDATE venta SET total = :total WHERE id_venta = :id_venta");
        $stmt_total->bindParam(':total', $total_venta);
        $stmt_total->bindParam(':id_venta', $id_venta);
        $stmt_total->execute();
        
        $conn->commit();
        
        $_SESSION['success'] = "Venta registrada correctamente";
        header("Location: listar.php");
        exit();
    } catch (PDOException $e) {
        $conn->rollBack();
        $error = "Error al registrar la venta: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Registrar Nueva Venta</h1>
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
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="id_cliente" class="form-label">Cliente</label>
                        <select class="form-select" id="id_cliente" name="id_cliente">
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?= $cliente['id_cliente'] ?>">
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
                                <option value="<?= $empleado['id_empleado'] ?>">
                                    <?= htmlspecialchars($empleado['apellido']) ?>, <?= htmlspecialchars($empleado['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="metodo_pago" class="form-label">Método de Pago</label>
                        <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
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
                                <th id="totalVenta">$0.00</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <input type="hidden" name="productos_venta" id="productosVenta">
                
                <div class="d-flex justify-content-between">
                    <a href="listar.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success" id="btnGuardar">
                        <i class="bi bi-check-circle"></i> Registrar Venta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productosSeleccionados = [];
    const selectProducto = document.getElementById('selectProducto');
    const cantidadInput = document.getElementById('cantidad');
    const btnAgregar = document.getElementById('btnAgregar');
    const tablaProductos = document.getElementById('tablaProductos').getElementsByTagName('tbody')[0];
    const totalVenta = document.getElementById('totalVenta');
    const productosVenta = document.getElementById('productosVenta');
    const btnGuardar = document.getElementById('btnGuardar');
    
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