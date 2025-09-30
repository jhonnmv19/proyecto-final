<?php
// admin/clientes/eliminar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

try {
    // Verificar si el cliente tiene ventas asociadas
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM venta WHERE id_cliente = :id");
    $stmt_check->bindParam(':id', $id);
    $stmt_check->execute();
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "No se puede eliminar el cliente porque tiene ventas asociadas";
        header("Location: listar.php");
        exit();
    }

    // Eliminar el cliente
    $stmt = $conn->prepare("DELETE FROM cliente WHERE id_cliente = :id");
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Cliente eliminado correctamente";
    } else {
        $_SESSION['error'] = "Error al eliminar el cliente";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: listar.php");
exit();
?>