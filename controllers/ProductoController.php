<?php
/**
 * Controlador: Producto
 * Maneja el catálogo de productos y filtrado por categoría.
 */
class ProductoController {

    public function index() {
        $productoModel = new Producto();
        $categoriaModel = new Categoria();

        // Buscar si hay un término de búsqueda
        $busqueda = isset($_GET['q']) ? trim(filter_input(INPUT_GET, 'q', FILTER_SANITIZE_SPECIAL_CHARS)) : '';
        
        if (!empty($busqueda)) {
            $productos = $productoModel->buscar($busqueda);
        } else {
            $productos = $productoModel->obtenerTodos();
        }

        $categorias = $categoriaModel->obtenerConConteo();

        $pageTitle = 'Productos — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/productos/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function categoria($id) {
        $productoModel = new Producto();
        $categoriaModel = new Categoria();

        $categoriaActual = $categoriaModel->obtenerPorId($id);
        
        if (!$categoriaActual) {
            header('Location: index.php?page=productos');
            exit;
        }

        $productos = $productoModel->obtenerPorCategoria($id);
        $categorias = $categoriaModel->obtenerConConteo();

        $pageTitle = htmlspecialchars($categoriaActual['nombre']) . ' — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/productos/categoria.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
