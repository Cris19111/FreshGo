<!-- Vista: Detalle de Pedido -->
<div class="container mt-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=home" class="text-success">Inicio</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=pedidos" class="text-success">Mis Pedidos</a></li>
            <li class="breadcrumb-item active">Pedido #<?= $pedidoActual['id'] ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Pedido #<?= $pedidoActual['id'] ?></h5>
                    <?php
                    $estadoClase = [
                        'pendiente' => 'bg-warning text-dark',
                        'procesando' => 'bg-info',
                        'enviado' => 'bg-primary',
                        'entregado' => 'bg-light text-success'
                    ];
                    $clase = $estadoClase[$pedidoActual['estado']] ?? 'bg-secondary';
                    ?>
                    <span class="badge <?= $clase ?> fs-6"><?= ucfirst($pedidoActual['estado']) ?></span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Precio Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($detalles as $detalle): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($detalle['imagen_url'])): ?>
                                            <img src="<?= htmlspecialchars($detalle['imagen_url']) ?>" 
                                                 alt="<?= htmlspecialchars($detalle['nombre']) ?>"
                                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                                 class="me-3">
                                            <?php endif; ?>
                                            <strong><?= htmlspecialchars($detalle['nombre']) ?></strong>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= $detalle['cantidad'] ?></td>
                                    <td class="text-end">B/. <?= number_format($detalle['precio_unitario'], 2) ?></td>
                                    <td class="text-end fw-bold">B/. <?= number_format($detalle['subtotal'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <td colspan="3" class="text-end fw-bold fs-5">Total:</td>
                                    <td class="text-end fw-bold fs-5 text-success">B/. <?= number_format($pedidoActual['total'], 2) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info del pedido -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-success"><i class="bi bi-info-circle"></i> Información del Pedido</h6>
                    <hr>
                    <p class="mb-2">
                        <i class="bi bi-calendar3 text-muted me-2"></i>
                        <strong>Fecha:</strong><br>
                        <span class="ms-4"><?= date('d/m/Y H:i', strtotime($pedidoActual['created_at'])) ?></span>
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-geo-alt text-muted me-2"></i>
                        <strong>Dirección:</strong><br>
                        <span class="ms-4"><?= htmlspecialchars($pedidoActual['direccion'] ?? 'Sin dirección') ?></span>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-box-seam text-muted me-2"></i>
                        <strong>Productos:</strong>
                        <span class="ms-1"><?= count($detalles) ?> artículos</span>
                    </p>
                </div>
            </div>

            <!-- Línea de tiempo del estado -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-success"><i class="bi bi-clock-history"></i> Estado del Pedido</h6>
                    <hr>
                    <?php
                    $estados = ['pendiente', 'procesando', 'enviado', 'entregado'];
                    $estadoActualIdx = array_search($pedidoActual['estado'], $estados);
                    ?>
                    <div class="timeline-vertical">
                        <?php foreach ($estados as $idx => $estado): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <?php if ($idx <= $estadoActualIdx): ?>
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <?php else: ?>
                                <i class="bi bi-circle text-muted fs-5"></i>
                                <?php endif; ?>
                            </div>
                            <span class="<?= $idx <= $estadoActualIdx ? 'fw-bold' : 'text-muted' ?>">
                                <?= ucfirst($estado) ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <a href="index.php?page=pedidos" class="btn btn-outline-success w-100 mt-3">
                <i class="bi bi-arrow-left"></i> Volver a Mis Pedidos
            </a>
        </div>
    </div>
</div>
