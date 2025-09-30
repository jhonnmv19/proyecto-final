<?php
// admin/administradores/crear.php
require_once '../../includes/auth.php';
require_once '../../includes/header.php';

// Verificar si el usuario actual es superadmin
$es_superadmin = $_SESSION['admin_id'] == 1;

if (!$es_superadmin) {
    header("Location: listar.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    
    try {
        // Verificar si el usuario ya existe
        $stmt_check = $conn->prepare("SELECT id_admin FROM administrador WHERE usuario = :usuario");
        $stmt_check->bindParam(':usuario', $usuario);
        $stmt_check->execute();
        
        if ($stmt_check->rowCount() > 0) {
            $error = "El nombre de usuario ya está en uso";
        } else {
            // Hash de la contraseña
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO administrador 
                                  (usuario, contraseña, nombre, apellido, email, telefono) 
                                  VALUES 
                                  (:usuario, :contrasena, :nombre, :apellido, :email, :telefono)");
            
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':contrasena', $contrasena_hash);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telefono', $telefono);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Administrador creado correctamente";
                header("Location: listar.php");
                exit();
            }
        }
    } catch (PDOException $e) {
        $error = "Error al crear el administrador: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Crear Nuevo Administrador</h1>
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
                        <input type="text" class="form-control" id="usuario" name="usuario" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono">
                    </div>
                    
                    <div class="col-12 d-flex justify-content-between">
                        <a href="listar.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Administrador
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