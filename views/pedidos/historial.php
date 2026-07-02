<!-- Vista: Historial de Pedidos -->
<div class="container mt-5">
    <h2 class="mb-4"><i class="bi bi-bag-check text-success"></i> Mis Pedidos</h2>

    <?php if (empty($pedidos)): ?>
    <!-- Sin pedidos -->
    <div class="text-center py-5">
        <i class="bi bi-bag-x text-muted" style="font-size: 5rem;"></i>
        <h4 class="mt-3 text-muted">Aún no tienes pedidos</h4>
        <p class="text-muted">Explora nuestro catálogo y realiza tu primera compra.</p>
        <a href="index.php?page=productos" class="btn btn-success btn-lg mt-2">
            <i class="bi bi-grid"></i> Ir al Catálogo
        </a>
    </div>

    <?php else: ?>
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total de pedidos: <strong><?= count($pedidos) ?></strong></span>
                        <a href="index.php?page=productos" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-cart-plus"></i> Seguir Comprando
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-success">
                                <tr>
                                    <th># Pedido</th>
                                    <th>Fecha</th>
                                    <th>Dirección</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-success">#<?= $pedido['id'] ?></span>
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar3 text-muted me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($pedido['direccion'] ?? 'Sin dirección') ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="fw-bold fs-6">B/. <?= number_format($pedido['total'], 2) ?></span>
                                    </td>
                                    <td>
                                        <?php
                                        $estadoClase = [
                                            'pendiente' => 'bg-warning text-dark',
                                            'procesando' => 'bg-info text-white',
                                            'enviado' => 'bg-primary',
                                            'entregado' => 'bg-success'
                                        ];
                                        $estadoIcono = [
                                            'pendiente' => 'bi-clock',
                                            'procesando' => 'bi-gear-wide-connected',
                                            'enviado' => 'bi-truck',
                                            'entregado' => 'bi-check-circle'
                                        ];
                                        $clase = $estadoClase[$pedido['estado']] ?? 'bg-secondary';
                                        $icono = $estadoIcono[$pedido['estado']] ?? 'bi-question-circle';
                                        ?>
                                        <span class="badge <?= $clase ?>">
                                            <i class="bi <?= $icono ?>"></i> <?= ucfirst($pedido['estado']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="index.php?page=pedidos&action=detalle&id=<?= $pedido['id'] ?>" 
                                           class="btn btn-sm btn-outline-success" title="Ver detalle">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
