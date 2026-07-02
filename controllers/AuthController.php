<?php
/**
 * Controlador: Auth
 * Maneja login, registro, logout. Implementa sesiones y cookies.
 */
class AuthController {

    /**
     * Mostrar formulario de login
     */
    public function loginForm() {
        // Si ya está autenticado, redirigir al inicio
        if (isset($_SESSION['usuario_id'])) {
            header('Location: index.php?page=home');
            exit;
        }

        // Verificar cookie de "recordar email"
        $emailRecordado = isset($_COOKIE['freshgo_email']) ? htmlspecialchars($_COOKIE['freshgo_email']) : '';

        $pageTitle = 'Iniciar Sesión — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/auth/login.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Procesar login (POST)
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        // Verificar token CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['error'] = 'Token de seguridad inválido. Intente de nuevo.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        // Sanitizar entradas
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $recordar = isset($_POST['recordar']);

        // Validar
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Todos los campos son obligatorios.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'El formato del correo electrónico no es válido.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        // Intentar login
        $usuarioModel = new Usuario();
        $result = $usuarioModel->login($email, $password);

        if ($result['success']) {
            // Establecer variables de sesión
            $_SESSION['usuario_id'] = $result['usuario']['id'];
            $_SESSION['usuario_nombre'] = $result['usuario']['nombre'];
            $_SESSION['usuario_email'] = $result['usuario']['email'];
            $_SESSION['usuario_rol'] = $result['usuario']['rol'];

            // Cookie de "recordar email" (30 días)
            if ($recordar) {
                setcookie('freshgo_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true);
            } else {
                // Eliminar la cookie si no quiere recordar
                setcookie('freshgo_email', '', time() - 3600, '/');
            }

            $_SESSION['success'] = '¡Bienvenido, ' . htmlspecialchars($result['usuario']['nombre']) . '!';
            header('Location: index.php?page=home');
            exit;
        } else {
            $_SESSION['error'] = $result['message'];
            header('Location: index.php?page=auth&action=login');
            exit;
        }
    }

    /**
     * Mostrar formulario de registro
     */
    public function registroForm() {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: index.php?page=home');
            exit;
        }

        $pageTitle = 'Registrarse — FreshGo Market';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/auth/registro.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Procesar registro (POST)
     */
    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=auth&action=registro');
            exit;
        }

        // Verificar token CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['error'] = 'Token de seguridad inválido. Intente de nuevo.';
            header('Location: index.php?page=auth&action=registro');
            exit;
        }

        // Sanitizar entradas
        $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $confirmar = $_POST['confirmar_password'] ?? '';

        // Validaciones
        $errores = [];
        if (empty($nombre) || strlen($nombre) < 3) {
            $errores[] = 'El nombre debe tener al menos 3 caracteres.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El formato del correo electrónico no es válido.';
        }
        if (strlen($password) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        }
        if ($password !== $confirmar) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        if (!empty($errores)) {
            $_SESSION['error'] = implode('<br>', $errores);
            header('Location: index.php?page=auth&action=registro');
            exit;
        }

        // Registrar usuario
        $usuarioModel = new Usuario();
        $result = $usuarioModel->registrar($nombre, $email, $password);

        if ($result['success']) {
            $_SESSION['success'] = '¡Registro exitoso! Ahora puedes iniciar sesión.';
            header('Location: index.php?page=auth&action=login');
            exit;
        } else {
            $_SESSION['error'] = $result['message'];
            header('Location: index.php?page=auth&action=registro');
            exit;
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        // Destruir la sesión
        session_unset();
        session_destroy();

        // Iniciar nueva sesión para el mensaje flash
        session_start();
        $_SESSION['success'] = 'Has cerrado sesión exitosamente.';

        header('Location: index.php?page=home');
        exit;
    }
}
