<?php
/**
 * Controlador: API (Web Service REST)
 * Proporciona un Web Service RESTful que devuelve datos en formato JSON.
 * Cumple con el requisito de implementar al menos un WS.
 */
class ApiController {

    /**
     * Listar todos los productos (GET /api/productos)
     */
    public function listarProductos() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        try {
            $productoModel = new Producto();
            
            // Verificar si hay filtro por categoría
            $categoriaId = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
            
            if ($categoriaId) {
                $productos = $productoModel->obtenerPorCategoria($categoriaId);
            } else {
                $productos = $productoModel->obtenerTodos();
            }

            echo json_encode([
                'status' => 'success',
                'count' => count($productos),
                'data' => $productos
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Error interno del servidor.'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    /**
     * Detalle de un producto (GET /api/productos?id=X)
     */
    public function productoDetalle($id) {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        try {
            $productoModel = new Producto();
            $producto = $productoModel->obtenerPorId($id);

            if ($producto) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $producto
                ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            } else {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Producto no encontrado.'
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Error interno del servidor.'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    /**
     * Listar categorías (GET /api/categorias)
     */
    public function listarCategorias() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        try {
            $categoriaModel = new Categoria();
            $categorias = $categoriaModel->obtenerConConteo();

            echo json_encode([
                'status' => 'success',
                'count' => count($categorias),
                'data' => $categorias
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Error interno del servidor.'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }
}
