<?php
// admin/categorias/eliminar.php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

// Verificar si hay productos asociados a esta categoría
$stmt = $conn->prepare("SELECT COUNT(*) FROM producto WHERE id_categoria = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$count = $stmt->fetchColumn();

if ($count > 0) {
    $_SESSION['error'] = "No se puede eliminar la categoría porque tiene productos asociados";
    header("Location: listar.php");
    exit();
}

$stmt = $conn->prepare("DELETE FROM categoria WHERE id_categoria = :id");
$stmt->bindParam(':id', $id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Categoría eliminada correctamente";
} else {
    $_SESSION['error'] = "Error al eliminar la categoría";
}

header("Location: listar.php");
exit();
?>