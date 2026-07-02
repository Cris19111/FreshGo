<?php
/**
 * Modelo: Pedido
 * Maneja operaciones sobre pedidos. Usa el procedimiento almacenado sp_crear_pedido.
 */
class Pedido {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Crear un pedido usando el procedimiento almacenado
     * @param int $usuarioId ID del usuario
     * @param array $items Array de ['producto_id' => id, 'cantidad' => qty]
     * @param string $direccion Dirección de envío
     * @return array Resultado con success, pedido_id y total
     */
    public function crearPedido($usuarioId, $items, $direccion) {
        try {
            // Limpiar la tabla temporal
            $this->db->exec("DELETE FROM carrito_temp");

            // Insertar los items del carrito en la tabla temporal
            $stmt = $this->db->prepare("INSERT INTO carrito_temp (producto_id, cantidad) VALUES (:producto_id, :cantidad)");
            foreach ($items as $item) {
                $stmt->execute([
                    ':producto_id' => $item['producto_id'],
                    ':cantidad' => $item['cantidad']
                ]);
            }

            // Llamar al procedimiento almacenado
            $stmt = $this->db->prepare("CALL sp_crear_pedido(:usuario_id, :direccion, @pedido_id, @total)");
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':direccion' => $direccion
            ]);
            $stmt->closeCursor();

            // Obtener los valores de salida
            $result = $this->db->query("SELECT @pedido_id AS pedido_id, @total AS total")->fetch();

            if ($result['pedido_id'] > 0) {
                return [
                    'success' => true,
                    'pedido_id' => $result['pedido_id'],
                    'total' => $result['total'],
                    'message' => 'Pedido creado exitosamente.'
                ];
            } else {
                return ['success' => false, 'message' => 'Error al crear el pedido.'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Obtener pedidos de un usuario
     */
    public function obtenerPorUsuario($usuarioId) {
        $stmt = $this->db->prepare(
            "SELECT * FROM pedidos WHERE usuario_id = :usuario_id ORDER BY created_at DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener detalles de un pedido
     */
    public function obtenerDetalles($pedidoId) {
        $stmt = $this->db->prepare(
            "SELECT dp.*, p.nombre, p.imagen_url 
             FROM detalle_pedidos dp 
             INNER JOIN productos p ON dp.producto_id = p.id 
             WHERE dp.pedido_id = :pedido_id"
        );
        $stmt->execute([':pedido_id' => $pedidoId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener todos los pedidos (admin)
     */
    public function obtenerTodos() {
        $stmt = $this->db->query(
            "SELECT p.*, u.nombre AS usuario_nombre, u.email AS usuario_email 
             FROM pedidos p 
             INNER JOIN usuarios u ON p.usuario_id = u.id 
             ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }
}
