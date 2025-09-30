<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Supermercado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 250px;
        }
        
        body {
            padding-top: 56px;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            width: var(--sidebar-width);
            height: calc(100vh - 56px);
            position: fixed;
            top: 56px;
            left: 0;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
        }
        
        .nav-link {
            border-radius: 5px;
            margin: 2px 0;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: #e9ecef;
        }
        
        .sidebar-collapsed {
            left: calc(-1 * var(--sidebar-width));
        }
        
        .content-expanded {
            margin-left: 0;
        }
        
        .dashboard-card {
            transition: transform 0.2s;
            height: 100%;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 992px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler me-2" type="button" onclick="toggleSidebar()">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="dashboard.php">SuperMark</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <div class="p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="../dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="categorias/listar.php">
                        <i class="bi bi-tags me-2"></i>Categorías
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="productos/listar.php">
                        <i class="bi bi-cart me-2"></i>Productos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="proveedores/listar.php">
                        <i class="bi bi-truck me-2"></i>Proveedores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="clientes/listar.php">
                        <i class="bi bi-people me-2"></i>Clientes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="empleados/listar.php">
                        <i class="bi bi-person-badge me-2"></i>Empleados
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ventas/listar.php">
                        <i class="bi bi-receipt me-2"></i>Ventas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="administradores/listar.php">
                        <i class="bi bi-shield-lock me-2"></i>Administradores
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <main class="main-content" id="mainContent">
        <div class="container-fluid pt-4 px-4">
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success alert-dismissible fade show">'.$_SESSION['success'].'
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show">'.$_SESSION['error'].'
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
                unset($_SESSION['error']);
            }
            ?>
            
            <script>
                function toggleSidebar() {
                    const sidebar = document.getElementById('sidebar');
                    const mainContent = document.getElementById('mainContent');
                    
                    sidebar.classList.toggle('sidebar-collapsed');
                    mainContent.classList.toggle('content-expanded');
                }
                
                // Cerrar sidebar al hacer clic fuera en móviles
                document.addEventListener('click', function(event) {
                    const sidebar = document.getElementById('sidebar');
                    const mainContent = document.getElementById('mainContent');
                    const isClickInsideSidebar = sidebar.contains(event.target);
                    const isNavbarToggler = event.target.closest('.navbar-toggler');
                    
                    if (window.innerWidth <= 992 && !isClickInsideSidebar && !isNavbarToggler) {
                        sidebar.classList.add('sidebar-collapsed');
                        mainContent.classList.add('content-expanded');
                    }
                });
            </script>