<?php
/**
 * Controlador: Carrito
 * Maneja el carrito de compras usando $_SESSION y el checkout con stored procedure.
 */
class CarritoController {

    /**
     * Ver carrito
     */
    public function ver() {
        $carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];
        $productosCarrito = [];
        $total = 0;

        if (!empty($carrito)) {
            $productoModel = new Producto();
            foreach ($carrito as $productoId => $cantidad) {
                $producto = $productoModel->obtenerPorId($productoId);
                if ($producto) {
                    $subtotal = $producto['precio'] * $cantidad;
                    $total += $subtotal;
                    $productosCarrito[] = [
                        'producto' => $producto,
                        'cantidad' => $cantidad,
                        'subtotal' => $subtotal
                    ];
                }
            }
        }

        $pageTitle = 'Carrito de Compras — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/carrito/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Agregar producto al carrito
     */
    public function agregar() {
        $productoId = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

        if (!$productoId) {
            // Intentar con GET (para botones directos)
            $productoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            $cantidad = 1;
        }

        if (!$cantidad || $cantidad < 1) {
            $cantidad = 1;
        }

        if ($productoId) {
            // Verificar que el producto existe
            $productoModel = new Producto();
            $producto = $productoModel->obtenerPorId($productoId);

            if ($producto) {
                if (!isset($_SESSION['carrito'])) {
                    $_SESSION['carrito'] = [];
                }

                if (isset($_SESSION['carrito'][$productoId])) {
                    $_SESSION['carrito'][$productoId] += $cantidad;
                } else {
                    $_SESSION['carrito'][$productoId] = $cantidad;
                }

                $_SESSION['success'] = '¡' . htmlspecialchars($producto['nombre']) . ' agregado al carrito!';
            } else {
                $_SESSION['error'] = 'Producto no encontrado.';
            }
        }

        // Redirigir a la página anterior o al carrito
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php?page=carrito';
        header('Location: ' . $referer);
        exit;
    }

    /**
     * Eliminar producto del carrito
     */
    public function eliminar() {
        $productoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($productoId && isset($_SESSION['carrito'][$productoId])) {
            unset($_SESSION['carrito'][$productoId]);
            $_SESSION['success'] = 'Producto eliminado del carrito.';
        }

        header('Location: index.php?page=carrito');
        exit;
    }

    /**
     * Actualizar cantidad de un producto en el carrito
     */
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productoId = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
            $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

            if ($productoId && $cantidad > 0) {
                $_SESSION['carrito'][$productoId] = $cantidad;
                $_SESSION['success'] = 'Carrito actualizado.';
            } elseif ($productoId && $cantidad <= 0) {
                unset($_SESSION['carrito'][$productoId]);
                $_SESSION['success'] = 'Producto eliminado del carrito.';
            }
        }

        header('Location: index.php?page=carrito');
        exit;
    }

    /**
     * Procesar checkout — usa el procedimiento almacenado
     */
    public function checkout() {
        // Verificar que el usuario está autenticado
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['error'] = 'Debes iniciar sesión para realizar un pedido.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=carrito');
            exit;
        }

        // Verificar CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['error'] = 'Token de seguridad inválido.';
            header('Location: index.php?page=carrito');
            exit;
        }

        $carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];
        if (empty($carrito)) {
            $_SESSION['error'] = 'El carrito está vacío.';
            header('Location: index.php?page=carrito');
            exit;
        }

        $direccion = htmlspecialchars(trim($_POST['direccion'] ?? 'Sin dirección'));

        // Preparar items para el procedimiento almacenado
        $items = [];
        foreach ($carrito as $productoId => $cantidad) {
            $items[] = [
                'producto_id' => $productoId,
                'cantidad' => $cantidad
            ];
        }

        // Crear pedido usando el stored procedure
        $pedidoModel = new Pedido();
        $result = $pedidoModel->crearPedido($_SESSION['usuario_id'], $items, $direccion);

        if ($result['success']) {
            // Vaciar el carrito
            unset($_SESSION['carrito']);
            $_SESSION['success'] = '¡Pedido #' . $result['pedido_id'] . ' creado exitosamente! Total: B/. ' . number_format($result['total'], 2);
            header('Location: index.php?page=home');
            exit;
        } else {
            $_SESSION['error'] = $result['message'];
            header('Location: index.php?page=carrito');
            exit;
        }
    }
}
