<!-- Vista: Home / Inicio -->
<section class="container mt-5">
    <div class="row">
        <article class="col-md-8">
            <h2><i class="bi bi-star-fill text-warning me-2"></i>Bienvenido a FreshGo</h2>
            <p class="lead">
                FreshGo Market es un supermercado online dedicado a ofrecer
                productos frescos, saludables y entregas rápidas en toda la Ciudad de Panamá.
            </p>
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=800"
                class="img-fluid rounded shadow" alt="Productos frescos FreshGo">
        </article>

        <aside class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h3 class="text-success"><i class="bi bi-tag-fill"></i> Promociones</h3>
                    <p>Descuentos en frutas y vegetales toda la semana.</p>
                    <a href="index.php?page=productos" class="btn btn-outline-success btn-sm">Ver ofertas</a>
                </div>
            </div>

            <!-- Categorías dinámicas -->
            <?php if (!empty($categorias)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="text-success"><i class="bi bi-grid-3x3-gap-fill"></i> Categorías</h5>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($categorias as $cat): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="index.php?page=productos&action=categoria&id=<?= $cat['id'] ?>" class="text-dark text-decoration-none">
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </a>
                            <span class="badge bg-success rounded-pill"><?= $cat['total_productos'] ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        </aside>
    </div>
</section>

<!-- Productos Destacados -->
<?php if (!empty($productosDestacados)): ?>
<section class="container mt-5">
    <h2 class="text-center mb-4">
        <i class="bi bi-fire text-danger"></i> Productos Destacados
    </h2>
    <div class="row g-4">
        <?php foreach ($productosDestacados as $producto): ?>
        <div class="col-md-4 col-lg-4">
            <div class="card shadow-sm border-0 h-100 producto-card">
                <img src="<?= htmlspecialchars($producto['imagen_url']) ?>"
                     class="card-img-top"
                     style="height: 200px; object-fit: cover;"
                     alt="<?= htmlspecialchars($producto['nombre']) ?>">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-success mb-2 align-self-start"><?= htmlspecialchars($producto['categoria_nombre'] ?? 'General') ?></span>
                    <h5><?= htmlspecialchars($producto['nombre']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($producto['descripcion']) ?></p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-success fs-5">B/. <?= number_format($producto['precio'], 2) ?></span>
                        <form action="index.php?page=carrito&action=agregar" method="POST" class="d-inline">
                            <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-cart-plus"></i> Añadir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="index.php?page=productos" class="btn btn-outline-success btn-lg">
            <i class="bi bi-grid"></i> Ver Todo el Catálogo
        </a>
    </div>
</section>
<?php endif; ?>

<!-- Sección de servicios destacados -->
<section class="container mt-5">
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div class="p-3">
                <i class="bi bi-truck text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">Delivery Rápido</h5>
                <p class="text-muted small">Entregas en menos de 2 horas en toda la ciudad.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3">
                <i class="bi bi-shield-check text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">100% Orgánico</h5>
                <p class="text-muted small">Productos certificados y libres de químicos.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3">
                <i class="bi bi-headset text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">Soporte 24/7</h5>
                <p class="text-muted small">Atención personalizada en todo momento.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3">
                <i class="bi bi-credit-card text-success" style="font-size: 2.5rem;"></i>
                <h5 class="mt-2">Pago Seguro</h5>
                <p class="text-muted small">Transacciones seguras y cifradas.</p>
            </div>
        </div>
    </div>
</section>
