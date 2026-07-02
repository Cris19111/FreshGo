<?php
/**
 * Modelo: Categoria
 * Maneja operaciones sobre las categorías de productos.
 */
class Categoria {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener todas las categorías
     */
    public function obtenerTodas() {
        $stmt = $this->db->query("SELECT * FROM categorias ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    /**
     * Obtener una categoría por ID
     */
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtener categorías con conteo de productos
     */
    public function obtenerConConteo() {
        $stmt = $this->db->query(
            "SELECT c.*, COUNT(p.id) AS total_productos 
             FROM categorias c 
             LEFT JOIN productos p ON p.categoria_id = c.id 
             GROUP BY c.id 
             ORDER BY c.nombre ASC"
        );
        return $stmt->fetchAll();
    }
}
