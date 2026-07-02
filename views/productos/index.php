<!-- Vista: Catálogo de Productos -->
<div class="container mt-5">
    <div class="row">
        <!-- ASIDE: Categorías -->
        <aside class="col-md-3 mb-4">
            <div class="card p-3 shadow-sm border-0">
                <h5 class="text-success mb-3"><i class="bi bi-list-ul"></i> Categorías</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item <?= empty($busqueda) ? 'active' : '' ?>">
                        <a href="index.php?page=productos" class="text-decoration-none <?= empty($busqueda) ? 'text-white' : 'text-dark' ?>">
                            <i class="bi bi-grid-3x3-gap"></i> Todos los Productos
                        </a>
                    </li>
                    <?php foreach ($categorias as $cat): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="index.php?page=productos&action=categoria&id=<?= $cat['id'] ?>" class="text-dark text-decoration-none">
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </a>
                        <span class="badge bg-success rounded-pill"><?= $cat['total_productos'] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Barra de búsqueda -->
                <h5 class="text-success mt-4 mb-3"><i class="bi bi-search"></i> Buscar</h5>
                <form action="index.php" method="GET">
                    <input type="hidden" name="page" value="productos">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control form-control-sm" 
                               placeholder="Buscar producto..." 
                               value="<?= htmlspecialchars($busqueda ?? '') ?>">
                        <button class="btn btn-success btn-sm" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <h5 class="text-success mt-4 mb-3"><i class="bi bi-tag-fill"></i> Ofertas</h5>
                <div class="bg-light p-2 rounded text-center">
                    <p class="mb-1 fw-bold text-danger">¡20% de Descuento!</p>
                    <p class="small text-muted mb-0">En todos los vegetales orgánicos este fin de semana.</p>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT: Productos -->
        <div class="col-md-9">
            <?php if (!empty($busqueda)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Resultados para: <strong>"<?= htmlspecialchars($busqueda) ?>"</strong>
                (<?= count($productos) ?> productos encontrados)
                <a href="index.php?page=productos" class="float-end text-decoration-none">Limpiar búsqueda</a>
            </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Todos los Productos</h4>
                <span class="text-muted"><?= count($productos) ?> productos</span>
            </div>

            <?php if (empty($productos)): ?>
            <div class="alert alert-warning text-center">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2">No se encontraron productos.</p>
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
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-success mb-2 align-self-start">
                                <?= htmlspecialchars($producto['categoria_nombre'] ?? 'General') ?>
                            </span>
                            <h5><?= htmlspecialchars($producto['nombre']) ?></h5>
                            <p class="text-muted small"><?= htmlspecialchars($producto['descripcion']) ?></p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-success fs-5">B/. <?= number_format($producto['precio'], 2) ?></span>
                                    <span class="text-muted small"><i class="bi bi-box-seam"></i> Stock: <?= $producto['stock'] ?></span>
                                </div>
                                <form action="index.php?page=carrito&action=agregar" method="POST" class="mt-2">
                                    <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-cart-plus"></i> Añadir al Carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
