<!-- Vista: Registro -->
<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card shadow p-4" style="width: 450px; border-radius: 20px;">
        <div class="text-center mb-4">
            <img src="img/lgo.png" alt="Logo FreshGo" width="180">
            <h2 class="mt-3"><i class="bi bi-person-plus"></i> Crear Cuenta</h2>
        </div>

        <form action="index.php?page=auth&action=doRegistro" method="POST" id="registroForm">
            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="mb-3">
                <label for="nombre" class="form-label">
                    <i class="bi bi-person"></i> Nombre Completo
                </label>
                <input type="text" 
                       id="nombre"
                       name="nombre" 
                       class="form-control" 
                       placeholder="Ingrese su nombre completo"
                       minlength="3"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="bi bi-envelope"></i> Correo Electrónico
                </label>
                <input type="email" 
                       id="email"
                       name="email" 
                       class="form-control" 
                       placeholder="Ingrese su correo"
                       required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="bi bi-lock"></i> Contraseña
                </label>
                <input type="password" 
                       id="password"
                       name="password" 
                       class="form-control" 
                       placeholder="Mínimo 6 caracteres"
                       minlength="6"
                       required>
            </div>

            <div class="mb-3">
                <label for="confirmar_password" class="form-label">
                    <i class="bi bi-lock-fill"></i> Confirmar Contraseña
                </label>
                <input type="password" 
                       id="confirmar_password"
                       name="confirmar_password" 
                       class="form-control" 
                       placeholder="Repita su contraseña"
                       minlength="6"
                       required>
            </div>

            <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-person-plus"></i> Registrarse
            </button>
        </form>

        <div class="text-center mt-3">
            <p>
                ¿Ya tienes cuenta?
                <a href="index.php?page=auth&action=login" class="text-success fw-bold">Inicia Sesión</a>
            </p>
        </div>
    </div>
</div>
