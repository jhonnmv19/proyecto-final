<?php
// admin/productos/eliminar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

try {
    // Verificar si el producto está asociado a alguna venta
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_producto = :id");
    $stmt_check->bindParam(':id', $id);
    $stmt_check->execute();
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "No se puede eliminar el producto porque está asociado a ventas";
        header("Location: listar.php");
        exit();
    }

    // Eliminar el producto
    $stmt = $conn->prepare("DELETE FROM producto WHERE id_producto = :id");
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Producto eliminado correctamente";
    } else {
        $_SESSION['error'] = "Error al eliminar el producto";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: listar.php");
exit();
?>