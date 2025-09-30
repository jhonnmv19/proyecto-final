<?php
// admin/ventas/eliminar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id_venta = $_GET['id'];

try {
    $conn->beginTransaction();
    
    // 1. Obtener detalles para actualizar stock
    $stmt_detalles = $conn->prepare("
        SELECT id_producto, cantidad 
        FROM detalle_venta 
        WHERE id_venta = :id_venta
    ");
    $stmt_detalles->bindParam(':id_venta', $id_venta);
    $stmt_detalles->execute();
    $detalles = $stmt_detalles->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. Actualizar stock de productos
    foreach ($detalles as $detalle) {
        $stmt_stock = $conn->prepare("
            UPDATE producto 
            SET stock = stock + :cantidad 
            WHERE id_producto = :id_producto
        ");
        $stmt_stock->bindParam(':cantidad', $detalle['cantidad']);
        $stmt_stock->bindParam(':id_producto', $detalle['id_producto']);
        $stmt_stock->execute();
    }
    
    // 3. Eliminar detalles de venta
    $stmt_eliminar_detalles = $conn->prepare("
        DELETE FROM detalle_venta 
        WHERE id_venta = :id_venta
    ");
    $stmt_eliminar_detalles->bindParam(':id_venta', $id_venta);
    $stmt_eliminar_detalles->execute();
    
    // 4. Eliminar la venta
    $stmt_eliminar_venta = $conn->prepare("
        DELETE FROM venta 
        WHERE id_venta = :id_venta
    ");
    $stmt_eliminar_venta->bindParam(':id_venta', $id_venta);
    $stmt_eliminar_venta->execute();
    
    $conn->commit();
    
    $_SESSION['success'] = "Venta eliminada correctamente";
} catch (PDOException $e) {
    $conn->rollBack();
    $_SESSION['error'] = "Error al eliminar la venta: " . $e->getMessage();
}

header("Location: listar.php");
exit();
?>