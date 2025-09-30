<?php
// admin/dashboard.php
require_once '../includes/auth.php';
require_once '../includes/header.php';



?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Panel de Administración</h1>
            <p class="text-muted">Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></p>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-tags fs-1 text-primary"></i>
                    <h5 class="card-title mt-3">Categorías</h5>
                    <p class="card-text text-muted">Gestionar categorías de productos</p>
                    <a href="categorias/listar.php" class="btn btn-primary stretched-link">Administrar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-cart fs-1 text-success"></i>
                    <h5 class="card-title mt-3">Productos</h5>
                    <p class="card-text text-muted">Gestionar productos del inventario</p>
                    <a href="productos/listar.php" class="btn btn-success stretched-link">Administrar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-truck fs-1 text-warning"></i>
                    <h5 class="card-title mt-3">Proveedores</h5>
                    <p class="card-text text-muted">Gestionar proveedores</p>
                    <a href="proveedores/listar.php" class="btn btn-warning stretched-link">Administrar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-people fs-1 text-info"></i>
                    <h5 class="card-title mt-3">Clientes</h5>
                    <p class="card-text text-muted">Gestionar clientes</p>
                    <a href="clientes/listar.php" class="btn btn-info stretched-link">Administrar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge fs-1 text-secondary"></i>
                    <h5 class="card-title mt-3">Empleados</h5>
                    <p class="card-text text-muted">Gestionar empleados</p>
                    <a href="empleados/listar.php" class="btn btn-secondary stretched-link">Administrar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-receipt fs-1 text-danger"></i>
                    <h5 class="card-title mt-3">Ventas</h5>
                    <p class="card-text text-muted">Gestionar ventas</p>
                    <a href="ventas/listar.php" class="btn btn-danger stretched-link">Administrar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="bi bi-shield-lock fs-1 text-dark"></i>
                    <h5 class="card-title mt-3">Administradores</h5>
                    <p class="card-text text-muted">Gestionar administradores</p>
                    <a href="administradores/listar.php" class="btn btn-dark stretched-link">Administrar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>