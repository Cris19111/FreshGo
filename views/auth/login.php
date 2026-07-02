<!-- Vista: Login -->
<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card shadow p-4" style="width: 420px; border-radius: 20px;">
        <div class="text-center mb-4">
            <img src="img/lgo.png" alt="Logo FreshGo" width="180">
            <h2 class="mt-3"><i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión</h2>
        </div>

        <form action="index.php?page=auth&action=doLogin" method="POST" id="loginForm">
            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="bi bi-envelope"></i> Correo Electrónico
                </label>
                <input type="email" 
                       id="email"
                       name="email" 
                       class="form-control" 
                       placeholder="Ingrese su correo"
                       value="<?= htmlspecialchars($emailRecordado ?? '') ?>"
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
                       placeholder="Ingrese su contraseña"
                       required>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="recordar" name="recordar" 
                       <?= !empty($emailRecordado) ? 'checked' : '' ?>>
                <label class="form-check-label" for="recordar">
                    Recordar mi correo
                </label>
            </div>

            <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-box-arrow-in-right"></i> Ingresar
            </button>
        </form>

        <div class="text-center mt-3">
            <p>
                ¿No tienes cuenta?
                <a href="index.php?page=auth&action=registro" class="text-success fw-bold">Regístrate</a>
            </p>
        </div>
    </div>
</div>
