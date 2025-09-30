<?php
// admin/proveedores/eliminar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

try {
    // Verificar si el proveedor tiene productos asociados
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM producto WHERE id_proveedor = :id");
    $stmt_check->bindParam(':id', $id);
    $stmt_check->execute();
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "No se puede eliminar el proveedor porque tiene productos asociados";
        header("Location: listar.php");
        exit();
    }

    // Eliminar el proveedor
    $stmt = $conn->prepare("DELETE FROM proveedor WHERE id_proveedor = :id");
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Proveedor eliminado correctamente";
    } else {
        $_SESSION['error'] = "Error al eliminar el proveedor";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: listar.php");
exit();
?>