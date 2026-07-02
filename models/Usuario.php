<?php
/**
 * Modelo: Usuario
 * Maneja operaciones de autenticación y gestión de usuarios.
 */
class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Registrar un nuevo usuario
     */
    public function registrar($nombre, $email, $password) {
        // Verificar si el email ya existe
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Este correo ya está registrado.'];
        }

        // Hash de la contraseña
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:nombre, :email, :password_hash, 'cliente')"
        );
        $result = $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':password_hash' => $passwordHash
        ]);

        if ($result) {
            return ['success' => true, 'message' => 'Registro exitoso.', 'id' => $this->db->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Error al registrar el usuario.'];
    }

    /**
     * Iniciar sesión
     */
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            return ['success' => true, 'usuario' => $usuario];
        }
        return ['success' => false, 'message' => 'Correo o contraseña incorrectos.'];
    }

    /**
     * Obtener usuario por ID
     */
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, created_at FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtener todos los usuarios (para admin)
     */
    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT id, nombre, email, rol, created_at FROM usuarios ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
