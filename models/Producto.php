<?php
/**
 * Modelo: Producto
 * Maneja operaciones CRUD sobre los productos del catálogo.
 */
class Producto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener todos los productos
     */
    public function obtenerTodos() {
        $stmt = $this->db->query(
            "SELECT p.*, c.nombre AS categoria_nombre 
             FROM productos p 
             LEFT JOIN categorias c ON p.categoria_id = c.id 
             ORDER BY p.nombre ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Obtener productos por categoría
     */
    public function obtenerPorCategoria($categoriaId) {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre 
             FROM productos p 
             LEFT JOIN categorias c ON p.categoria_id = c.id 
             WHERE p.categoria_id = :categoria_id 
             ORDER BY p.nombre ASC"
        );
        $stmt->execute([':categoria_id' => $categoriaId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener un producto por ID
     */
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre 
             FROM productos p 
             LEFT JOIN categorias c ON p.categoria_id = c.id 
             WHERE p.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtener productos destacados
     */
    public function obtenerDestacados() {
        $stmt = $this->db->query(
            "SELECT p.*, c.nombre AS categoria_nombre 
             FROM productos p 
             LEFT JOIN categorias c ON p.categoria_id = c.id 
             WHERE p.destacado = 1 
             ORDER BY RAND() 
             LIMIT 6"
        );
        return $stmt->fetchAll();
    }

    /**
     * Buscar productos por nombre o descripción
     */
    public function buscar($termino) {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre 
             FROM productos p 
             LEFT JOIN categorias c ON p.categoria_id = c.id 
             WHERE p.nombre LIKE :termino OR p.descripcion LIKE :termino2 
             ORDER BY p.nombre ASC"
        );
        $like = "%{$termino}%";
        $stmt->execute([':termino' => $like, ':termino2' => $like]);
        return $stmt->fetchAll();
    }
}
