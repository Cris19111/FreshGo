<?php
/**
 * Controlador: Contacto
 * Maneja el formulario de contacto con validación y sanitización.
 */
class ContactoController {

    /**
     * Mostrar formulario de contacto
     */
    public function index() {
        $pageTitle = 'Contáctanos — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/contacto/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Procesar envío del formulario de contacto (POST)
     */
    public function enviar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=contacto');
            exit;
        }

        // Verificar CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['error'] = 'Token de seguridad inválido.';
            header('Location: index.php?page=contacto');
            exit;
        }

        // Sanitizar entradas
        $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

        // Validaciones
        $errores = [];
        if (empty($nombre) || strlen($nombre) < 2) {
            $errores[] = 'El nombre debe tener al menos 2 caracteres.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El formato del correo electrónico no es válido.';
        }
        if (empty($mensaje) || strlen($mensaje) < 10) {
            $errores[] = 'El mensaje debe tener al menos 10 caracteres.';
        }

        if (!empty($errores)) {
            $_SESSION['error'] = implode('<br>', $errores);
            header('Location: index.php?page=contacto');
            exit;
        }

        // Guardar en la base de datos
        $contactoModel = new Contacto();
        $result = $contactoModel->guardar($nombre, $email, $mensaje);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }

        header('Location: index.php?page=contacto');
        exit;
    }
}
