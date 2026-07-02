<?php
/**
 * FreshGo Market — Front Controller (index.php)
 * Punto de entrada principal del sitio. Gestiona el enrutamiento MVC.
 * Proyecto 2 — Desarrollo de Software VII — UTP 2026
 */

// Iniciar sesión PHP
session_start();

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Cargar configuración
require_once __DIR__ . '/config/database.php';

// Cargar modelos
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/models/Categoria.php';
require_once __DIR__ . '/models/Pedido.php';
require_once __DIR__ . '/models/Contacto.php';

// Cargar controladores
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/ProductoController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CarritoController.php';
require_once __DIR__ . '/controllers/ContactoController.php';
require_once __DIR__ . '/controllers/ApiController.php';
require_once __DIR__ . '/controllers/PedidoController.php';

// Obtener la página y acción solicitadas
$page = isset($_GET['page']) ? htmlspecialchars($_GET['page']) : 'home';
$action = isset($_GET['action']) ? htmlspecialchars($_GET['action']) : 'index';

// Router: despachar a los controladores
switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    case 'productos':
        $controller = new ProductoController();
        if ($action === 'categoria') {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->categoria($id);
        } else {
            $controller->index();
        }
        break;

    case 'auth':
        $controller = new AuthController();
        switch ($action) {
            case 'login':
                $controller->loginForm();
                break;
            case 'doLogin':
                $controller->login();
                break;
            case 'registro':
                $controller->registroForm();
                break;
            case 'doRegistro':
                $controller->registro();
                break;
            case 'logout':
                $controller->logout();
                break;
            default:
                $controller->loginForm();
                break;
        }
        break;

    case 'carrito':
        $controller = new CarritoController();
        switch ($action) {
            case 'agregar':
                $controller->agregar();
                break;
            case 'eliminar':
                $controller->eliminar();
                break;
            case 'actualizar':
                $controller->actualizar();
                break;
            case 'checkout':
                $controller->checkout();
                break;
            default:
                $controller->ver();
                break;
        }
        break;

    case 'contacto':
        $controller = new ContactoController();
        if ($action === 'enviar') {
            $controller->enviar();
        } else {
            $controller->index();
        }
        break;

    case 'pedidos':
        $controller = new PedidoController();
        if ($action === 'detalle') {
            $controller->detalle();
        } else {
            $controller->historial();
        }
        break;

    case 'nosotros':
        require_once __DIR__ . '/views/layout/header.php';
        require_once __DIR__ . '/views/nosotros/index.php';
        require_once __DIR__ . '/views/layout/footer.php';
        break;

    case 'servicios':
        require_once __DIR__ . '/views/layout/header.php';
        require_once __DIR__ . '/views/servicios/index.php';
        require_once __DIR__ . '/views/layout/footer.php';
        break;

    // ---- WEB SERVICE REST (API) ----
    case 'api':
        $controller = new ApiController();
        switch ($action) {
            case 'productos':
                $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
                if ($id) {
                    $controller->productoDetalle($id);
                } else {
                    $controller->listarProductos();
                }
                break;
            case 'categorias':
                $controller->listarCategorias();
                break;
            default:
                $controller->listarProductos();
                break;
        }
        break;

    default:
        // Página no encontrada — mostrar inicio
        $controller = new HomeController();
        $controller->index();
        break;
}
