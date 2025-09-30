<?php
// admin/administradores/eliminar.php
require_once '../../includes/auth.php';

// Verificar si el usuario actual es superadmin
$es_superadmin = $_SESSION['admin_id'] == 1;

if (!$es_superadmin || !isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id_admin = $_GET['id'];

// No permitir eliminar al superadmin (ID 1) o a sí mismo
if ($id_admin == 1 || $id_admin == $_SESSION['admin_id']) {
    $_SESSION['error'] = "No puedes eliminar este administrador";
    header("Location: listar.php");
    exit();
}

try {
    $stmt = $conn->prepare("DELETE FROM administrador WHERE id_admin = :id");
    $stmt->bindParam(':id', $id_admin);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Administrador eliminado correctamente";
    } else {
        $_SESSION['error'] = "Error al eliminar el administrador";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: listar.php");
exit();
?>