<?php
// admin/categorias/editar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM categoria WHERE id_categoria = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$categoria = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$categoria) {
    header("Location: listar.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    
    $stmt = $conn->prepare("UPDATE categoria SET nombre = :nombre WHERE id_categoria = :id");
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        header("Location: listar.php");
        exit();
    } else {
        $error = "Error al actualizar la categoría";
    }
}
?>

<div class="container">
    <h1>Editar Categoría</h1>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" class="form-control" 
                   value="<?php echo htmlspecialchars($categoria['nombre']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php
require_once '../../includes/footer.php';
?>