<!-- Vista: Carrito de Compras -->
<div class="container mt-5">
    <h2 class="mb-4"><i class="bi bi-cart3 text-success"></i> Carrito de Compras</h2>

    <?php if (empty($productosCarrito)): ?>
    <!-- Carrito vacío -->
    <div class="text-center py-5">
        <i class="bi bi-cart-x text-muted" style="font-size: 5rem;"></i>
        <h4 class="mt-3 text-muted">Tu carrito está vacío</h4>
        <p class="text-muted">Agrega algunos productos y vuelve aquí para completar tu pedido.</p>
        <a href="index.php?page=productos" class="btn btn-success btn-lg mt-2">
            <i class="bi bi-grid"></i> Ir al Catálogo
        </a>
    </div>

    <?php else: ?>
    <div class="row">
        <!-- Tabla del carrito -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-success">
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th style="width: 130px;">Cantidad</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productosCarrito as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= htmlspecialchars($item['producto']['imagen_url']) ?>" 
                                                 alt="<?= htmlspecialchars($item['producto']['nombre']) ?>"
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                                 class="me-3">
                                            <div>
                                                <strong><?= htmlspecialchars($item['producto']['nombre']) ?></strong>
                                                <br>
                                                <small class="text-muted"><?= htmlspecialchars($item['producto']['categoria_nombre'] ?? '') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>B/. <?= number_format($item['producto']['precio'], 2) ?></td>
                                    <td>
                                        <form action="index.php?page=carrito&action=actualizar" method="POST" class="d-flex">
                                            <input type="hidden" name="producto_id" value="<?= $item['producto']['id'] ?>">
                                            <input type="number" name="cantidad" value="<?= $item['cantidad'] ?>" 
                                                   min="1" max="99" class="form-control form-control-sm" style="width: 70px;">
                                            <button type="submit" class="btn btn-sm btn-outline-success ms-1" title="Actualizar">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="fw-bold text-success">B/. <?= number_format($item['subtotal'], 2) ?></td>
                                    <td>
                                        <a href="index.php?page=carrito&action=eliminar&id=<?= $item['producto']['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <a href="index.php?page=productos" class="btn btn-outline-success">
                    <i class="bi bi-arrow-left"></i> Seguir Comprando
                </a>
            </div>
        </div>

        <!-- Resumen del pedido -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-receipt"></i> Resumen del Pedido</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal (<?= $totalCarrito ?> items):</span>
                        <span>B/. <?= number_format($total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery:</span>
                        <span class="text-success">Gratis</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong class="fs-5">Total:</strong>
                        <strong class="fs-5 text-success">B/. <?= number_format($total, 2) ?></strong>
                    </div>

                    <?php if (isset($_SESSION['usuario_id'])): ?>
                    <!-- Formulario de checkout -->
                    <form action="index.php?page=carrito&action=checkout" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <div class="mb-3">
                            <label for="direccion" class="form-label">
                                <i class="bi bi-geo-alt"></i> Dirección de Envío
                            </label>
                            <textarea name="direccion" id="direccion" class="form-control" rows="2" 
                                      placeholder="Ingresa tu dirección de entrega" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="bi bi-bag-check"></i> Realizar Pedido
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="alert alert-info text-center small">
                        <i class="bi bi-info-circle"></i> Debes <a href="index.php?page=auth&action=login" class="text-success fw-bold">iniciar sesión</a> para completar tu pedido.
                    </div>
                    <a href="index.php?page=auth&action=login" class="btn btn-success w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
