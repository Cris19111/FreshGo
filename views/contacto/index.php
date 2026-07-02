<!-- Vista: Contacto -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="text-center text-success mb-4">
                    <i class="bi bi-envelope-paper-fill"></i> Contáctanos
                </h2>
                <p class="text-center text-muted mb-4">
                    ¿Tienes alguna pregunta, sugerencia o comentario? Llena el formulario y te responderemos lo antes posible.
                </p>

                <form action="index.php?page=contacto&action=enviar" method="POST" id="contactoForm">
                    <!-- Token CSRF -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">
                            <i class="bi bi-person"></i> Nombre
                        </label>
                        <input type="text" 
                               id="nombre"
                               name="nombre" 
                               class="form-control" 
                               placeholder="Ingrese su nombre"
                               minlength="2"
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
                        <label for="mensaje" class="form-label">
                            <i class="bi bi-chat-left-text"></i> Mensaje
                        </label>
                        <textarea id="mensaje"
                                  name="mensaje" 
                                  class="form-control" 
                                  rows="5" 
                                  placeholder="Escribe tu mensaje (mínimo 10 caracteres)"
                                  minlength="10"
                                  required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-send"></i> Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Información de contacto adicional -->
    <div class="row mt-5 text-center">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <i class="bi bi-geo-alt-fill text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">Dirección</h5>
                <p class="text-muted">Ciudad de Panamá, Panamá</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <i class="bi bi-telephone-fill text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">Teléfono</h5>
                <p class="text-muted">+507 1234-5678</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <i class="bi bi-envelope-fill text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">Email</h5>
                <p class="text-muted">info@freshgo.com</p>
            </div>
        </div>
    </div>
</div>
