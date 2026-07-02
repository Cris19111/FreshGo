<?php
/**
 * Modelo: Contacto
 * Maneja operaciones sobre mensajes de contacto.
 */
class Contacto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Guardar un nuevo mensaje de contacto
     */
    public function guardar($nombre, $email, $mensaje) {
        $stmt = $this->db->prepare(
            "INSERT INTO contacto (nombre, email, mensaje) VALUES (:nombre, :email, :mensaje)"
        );
        $result = $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':mensaje' => $mensaje
        ]);

        if ($result) {
            return ['success' => true, 'message' => 'Mensaje enviado exitosamente. Te contactaremos pronto.'];
        }
        return ['success' => false, 'message' => 'Error al enviar el mensaje.'];
    }

    /**
     * Obtener todos los mensajes (admin)
     */
    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT * FROM contacto ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
