<?php
/**
 * Controlador: Pedidos
 * Maneja el historial de pedidos del usuario autenticado.
 */
class PedidoController {

    /**
     * Mostrar historial de pedidos del usuario
     */
    public function historial() {
        // Verificar autenticación
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['error'] = 'Debes iniciar sesión para ver tus pedidos.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $pedidoModel = new Pedido();
        $pedidos = $pedidoModel->obtenerPorUsuario($_SESSION['usuario_id']);

        $pageTitle = 'Mis Pedidos — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/pedidos/historial.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Ver detalle de un pedido específico
     */
    public function detalle() {
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['error'] = 'Debes iniciar sesión para ver tus pedidos.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $pedidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$pedidoId) {
            header('Location: index.php?page=pedidos');
            exit;
        }

        $pedidoModel = new Pedido();

        // Verificar que el pedido pertenece al usuario
        $pedidos = $pedidoModel->obtenerPorUsuario($_SESSION['usuario_id']);
        $pedidoActual = null;
        foreach ($pedidos as $p) {
            if ((int)$p['id'] === $pedidoId) {
                $pedidoActual = $p;
                break;
            }
        }

        if (!$pedidoActual) {
            $_SESSION['error'] = 'Pedido no encontrado.';
            header('Location: index.php?page=pedidos');
            exit;
        }

        $detalles = $pedidoModel->obtenerDetalles($pedidoId);

        $pageTitle = 'Pedido #' . $pedidoId . ' — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/pedidos/detalle.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
