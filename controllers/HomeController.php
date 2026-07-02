<?php
/**
 * Controlador: Home
 * Maneja la página de inicio con productos destacados.
 */
class HomeController {

    public function index() {
        $productoModel = new Producto();
        $categoriaModel = new Categoria();

        $productosDestacados = $productoModel->obtenerDestacados();
        $categorias = $categoriaModel->obtenerConConteo();

        // Cargar la vista
        $pageTitle = 'FreshGo Market — Productos Frescos hasta tu Hogar';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/home/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
