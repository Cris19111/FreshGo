<?php
/**
 * Layout: Header
 * Encabezado y navegación reutilizable para todas las vistas.
 */

// Contar productos en el carrito
$totalCarrito = 0;
if (isset($_SESSION['carrito'])) {
    $totalCarrito = array_sum($_SESSION['carrito']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FreshGo Market — Supermercado online de productos frescos, orgánicos y saludables con entrega a domicilio en Panamá.">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'FreshGo Market' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- Header con imagen de fondo -->
<header class="text-white text-center p-4">
    <img src="img/lgo.png" alt="Logo FreshGo Market" width="420">
    <h1>FreshGo Market</h1>
    <p class="lead">Productos frescos hasta tu hogar</p>
</header>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=home">
            <i class="bi bi-leaf me-1"></i> FreshGo
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home">
                        <i class="bi bi-house-door"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=productos">
                        <i class="bi bi-grid"></i> Productos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=servicios">
                        <i class="bi bi-gear"></i> Servicios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=nosotros">
                        <i class="bi bi-people"></i> Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=contacto">
                        <i class="bi bi-envelope"></i> Contacto
                    </a>
                </li>

                <!-- Carrito -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="index.php?page=carrito">
                        <i class="bi bi-cart3"></i> Carrito
                        <?php if ($totalCarrito > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-badge">
                            <?= $totalCarrito ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </li>

                <!-- Autenticación -->
                <?php if (isset($_SESSION['usuario_id'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><span class="dropdown-item-text text-muted small"><?= htmlspecialchars($_SESSION['usuario_email']) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?page=pedidos"><i class="bi bi-bag-check"></i> Mis Pedidos</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?page=auth&action=logout"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=auth&action=login">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Mensajes Flash (Success / Error) -->
<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show m-0 rounded-0 text-center" role="alert" id="flash-alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    <?= $_SESSION['success'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 text-center" role="alert" id="flash-alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <?= $_SESSION['error'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>
