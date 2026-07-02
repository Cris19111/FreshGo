<!-- Vista: Productos por Categoría -->
<div class="container mt-5">
    <div class="row">
        <!-- ASIDE: Categorías -->
        <aside class="col-md-3 mb-4">
            <div class="card p-3 shadow-sm border-0">
                <h5 class="text-success mb-3"><i class="bi bi-list-ul"></i> Categorías</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="index.php?page=productos" class="text-dark text-decoration-none">
                            <i class="bi bi-grid-3x3-gap"></i> Todos los Productos
                        </a>
                    </li>
                    <?php foreach ($categorias as $cat): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center <?= ($cat['id'] == $categoriaActual['id']) ? 'active' : '' ?>">
                        <a href="index.php?page=productos&action=categoria&id=<?= $cat['id'] ?>" 
                           class="text-decoration-none <?= ($cat['id'] == $categoriaActual['id']) ? 'text-white' : 'text-dark' ?>">
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </a>
                        <span class="badge <?= ($cat['id'] == $categoriaActual['id']) ? 'bg-white text-success' : 'bg-success' ?> rounded-pill">
                            <?= $cat['total_productos'] ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <h5 class="text-success mt-4 mb-3"><i class="bi bi-tag-fill"></i> Ofertas</h5>
                <div class="bg-light p-2 rounded text-center">
                    <p class="mb-1 fw-bold text-danger">¡20% de Descuento!</p>
                    <p class="small text-muted mb-0">En todos los vegetales orgánicos este fin de semana.</p>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="col-md-9">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?page=home" class="text-success">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=productos" class="text-success">Productos</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($categoriaActual['nombre']) ?></li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><?= htmlspecialchars($categoriaActual['nombre']) ?></h4>
                <span class="text-muted"><?= count($productos) ?> productos</span>
            </div>

            <?php if (!empty($categoriaActual['descripcion'])): ?>
            <p class="text-muted mb-4"><?= htmlspecialchars($categoriaActual['descripcion']) ?></p>
            <?php endif; ?>

            <?php if (empty($productos)): ?>
            <div class="alert alert-warning text-center">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2">No hay productos en esta categoría.</p>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($productos as $producto): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100 producto-card">
                        <img src="<?= htmlspecialchars($producto['imagen_url']) ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;"
                             alt="<?= htmlspecialchars($producto['nombre']) ?>">
                        <div class="card-body text-center d-flex flex-column">
                            <h5><?= htmlspecialchars($producto['nombre']) ?></h5>
                            <p class="text-muted small"><?= htmlspecialchars($producto['descripcion']) ?></p>
                            <p class="text-success fw-bold fs-5">B/. <?= number_format($producto['precio'], 2) ?></p>
                            <form action="index.php?page=carrito&action=agregar" method="POST" class="mt-auto">
                                <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <button type="submit" class="btn btn-outline-success w-100">
                                    <i class="bi bi-cart-plus"></i> Añadir al Carrito
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
