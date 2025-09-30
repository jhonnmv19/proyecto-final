<?php
// admin/administradores/editar.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit();
}

$id_admin = $_GET['id'];
$es_superadmin = $_SESSION['admin_id'] == 1;
$es_mi_perfil = $_SESSION['admin_id'] == $id_admin;

// Solo permitir edición si es superadmin o es su propio perfil
if (!$es_superadmin && !$es_mi_perfil) {
    header("Location: listar.php");
    exit();
}

// Obtener el administrador a editar
$stmt = $conn->prepare("SELECT * FROM administrador WHERE id_admin = :id");
$stmt->bindParam(':id', $id_admin);
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    header("Location: listar.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $cambiar_contrasena = isset($_POST['cambiar_contrasena']);
    
    try {
        // Verificar si el usuario ya existe (excepto para el mismo)
        $stmt_check = $conn->prepare("SELECT id_admin FROM administrador WHERE usuario = :usuario AND id_admin != :id");
        $stmt_check->bindParam(':usuario', $usuario);
        $stmt_check->bindParam(':id', $id_admin);
        $stmt_check->execute();
        
        if ($stmt_check->rowCount() > 0) {
            $error = "El nombre de usuario ya está en uso";
        } else {
            if ($cambiar_contrasena && !empty($_POST['nueva_contrasena'])) {
                $nueva_contrasena = password_hash($_POST['nueva_contrasena'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE administrador SET 
                                      usuario = :usuario,
                                      contraseña = :contrasena,
                                      nombre = :nombre,
                                      apellido = :apellido,
                                      email = :email,
                                      telefono = :telefono
                                      WHERE id_admin = :id");
                $stmt->bindParam(':contrasena', $nueva_contrasena);
            } else {
                $stmt = $conn->prepare("UPDATE administrador SET 
                                      usuario = :usuario,
                                      nombre = :nombre,
                                      apellido = :apellido,
                                      email = :email,
                                      telefono = :telefono
                                      WHERE id_admin = :id");
            }
            
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':id', $id_admin);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Administrador actualizado correctamente";
                
                // Si es su propio perfil, actualizar datos de sesión
                if ($es_mi_perfil) {
                    $_SESSION['admin_nombre'] = $nombre;
                }
                
                header("Location: listar.php");
                exit();
            }
        }
    } catch (PDOException $e) {
        $error = "Error al actualizar el administrador: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Editar Administrador</h1>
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
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" 
                               value="<?= htmlspecialchars($admin['usuario']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="cambiarContrasena" name="cambiar_contrasena">
                            <label class="form-check-label" for="cambiarContrasena">
                                Cambiar contraseña
                            </label>
                        </div>
                        <div id="contrasenaContainer" style="display: none;">
                            <label for="nueva_contrasena" class="form-label mt-2">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="nueva_contrasena" name="nueva_contrasena">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($admin['nombre']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" 
                               value="<?= htmlspecialchars($admin['apellido']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($admin['email']) ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" 
                               value="<?= htmlspecialchars($admin['telefono']) ?>">
                    </div>
                    
                    <div class="col-12 d-flex justify-content-between">
                        <a href="listar.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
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

<script>
document.getElementById('cambiarContrasena').addEventListener('change', function() {
    const contrasenaContainer = document.getElementById('contrasenaContainer');
    if (this.checked) {
        contrasenaContainer.style.display = 'block';
        document.getElementById('nueva_contrasena').required = true;
    } else {
        contrasenaContainer.style.display = 'none';
        document.getElementById('nueva_contrasena').required = false;
    }
});
</script>

<?php
require_once '../../includes/footer.php';
?>