
<?php
// admin/empleados/eliminar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

try {
    // Verificar si el empleado tiene ventas asociadas
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM venta WHERE id_empleado = :id");
    $stmt_check->bindParam(':id', $id);
    $stmt_check->execute();
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "No se puede eliminar el empleado porque tiene ventas asociadas";
        header("Location: listar.php");
        exit();
    }

    // Eliminar el empleado
    $stmt = $conn->prepare("DELETE FROM empleado WHERE id_empleado = :id");
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Empleado eliminado correctamente";
    } else {
        $_SESSION['error'] = "Error al eliminar el empleado";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: listar.php");
exit();
?>