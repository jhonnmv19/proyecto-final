<?php
// admin/empleados/editar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id = $_GET['id'];

// Obtener el empleado a editar
$stmt = $conn->prepare("SELECT * FROM empleado WHERE id_empleado = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$empleado = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$empleado) {
    header("Location: listar.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cargo = $_POST['cargo'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $salario = $_POST['salario'];
    
    try {
        $stmt = $conn->prepare("UPDATE empleado SET 
                            nombre = :nombre,
                            apellido = :apellido,
                            cargo = :cargo,
                            telefono = :telefono,
                            email = :email,
                            direccion = :direccion,
                            salario = :salario
                            WHERE id_empleado = :id");
        
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':cargo', $cargo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':salario', $salario);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Empleado actualizado correctamente";
            header("Location: listar.php");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error al actualizar el empleado: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Editar Empleado</h1>
        </div>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                            value="<?= htmlspecialchars($empleado['nombre']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" 
                            value="<?= htmlspecialchars($empleado['apellido']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="cargo" class="form-label">Cargo</label>
                        <input type="text" class="form-control" id="cargo" name="cargo" 
                            value="<?= htmlspecialchars($empleado['cargo']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" 
                            value="<?= htmlspecialchars($empleado['telefono']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                            value="<?= htmlspecialchars($empleado['email']) ?>">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="salario" class="form-label">Salario</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="salario" name="salario" 
                                step="0.01" min="0" value="<?= $empleado['salario'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" 
                            value="<?= htmlspecialchars($empleado['direccion']) ?>">
                    </div>
                    
                    <div class="col-12 d-flex justify-content-between">
                        <a href="listar.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once '../../includes/footer.php';
?>