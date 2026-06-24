<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Initialize session stock if not set
if (!isset($_SESSION['stock'])) {
    $_SESSION['stock'] = [
        1 => ['id' => 1, 'insumo' => 'Reactivo Hemograma (viales)', 'tipo' => 'Reactivo', 'stock' => 120, 'critico' => 30, 'unidad' => 'viales'],
        2 => ['id' => 2, 'insumo' => 'Reactivo Glucemia (viales)', 'tipo' => 'Reactivo', 'stock' => 85, 'critico' => 20, 'unidad' => 'viales'],
        3 => ['id' => 3, 'insumo' => 'Reactivo Colesterol Lipídico (viales)', 'tipo' => 'Reactivo', 'stock' => 18, 'critico' => 25, 'unidad' => 'viales'], // Critically Low
        4 => ['id' => 4, 'insumo' => 'Tiras Reactivas Orina (u)', 'tipo' => 'Consumible', 'stock' => 350, 'critico' => 100, 'unidad' => 'unidades'],
        5 => ['id' => 5, 'insumo' => 'Agujas Descartables 21G (u)', 'tipo' => 'Consumible', 'stock' => 480, 'critico' => 150, 'unidad' => 'unidades'],
        6 => ['id' => 6, 'insumo' => 'Tubo Ensayo EDTA (u)', 'tipo' => 'Consumible', 'stock' => 290, 'critico' => 80, 'unidad' => 'unidades']
    ];
}

// Replenish stock POST action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'replenish') {
    $insumo_id = intval($_POST['insumo_id'] ?? 0);
    $qty = intval($_POST['qty'] ?? 0);

    if (isset($_SESSION['stock'][$insumo_id]) && $qty > 0) {
        $_SESSION['stock'][$insumo_id]['stock'] += $qty;
        header("Location: stock.php?msg=replenished");
        exit;
    }
}

$stockItems = $_SESSION['stock'];

// Calculate critical items count
$criticalCount = 0;
foreach ($stockItems as $item) {
    if ($item['stock'] < $item['critico']) {
        $criticalCount++;
    }
}

$pageTitle = "Control de Inventario y Stock";
$activePage = "stock";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- Content Area -->
<div id="content">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-light">
        <div class="container-fluid">
            <button type="button" id="sidebarCollapse" class="navbar-btn">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-3">
                <h4 class="fw-bold mb-0">Inventario e Insumos</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Control de stock de reactivos y descartables médicos del laboratorio</p>
            </div>
        </div>
    </nav>

    <!-- Stock Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-white">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">TOTAL DE INSUMOS</span>
                    <h3 class="fw-bold text-primary mt-1 mb-0"><?php echo count($stockItems); ?> Items</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 <?php echo ($criticalCount > 0) ? 'border-start border-danger border-4' : ''; ?>">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">ALERTAS DE STOCK CRÍTICO</span>
                    <h3 class="fw-bold <?php echo ($criticalCount > 0) ? 'text-danger' : 'text-success'; ?> mt-1 mb-0">
                        <?php echo $criticalCount; ?> Insumos bajos
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-light border-0">
                <div class="card-body-custom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">ESTADO GENERAL</span>
                        <h4 class="fw-bold mt-1 mb-0 text-dark"><?php echo ($criticalCount > 0) ? 'Atención Requerida' : 'Óptimo'; ?></h4>
                    </div>
                    <i class="bi <?php echo ($criticalCount > 0) ? 'bi-exclamation-triangle-fill text-warning fs-2' : 'bi-shield-check text-success fs-2'; ?>"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Table -->
    <div class="card card-custom">
        <div class="card-header-custom">
            <h5><i class="bi bi-box-seam-fill me-2 text-primary"></i>Inventario Bioquímico</h5>
            <span class="badge bg-light text-dark">Lotes Activos</span>
        </div>
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Insumo / Reactivo</th>
                            <th>Tipo</th>
                            <th>Stock Actual</th>
                            <th>Punto Crítico</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stockItems as $item): 
                            $isCritical = $item['stock'] < $item['critico'];
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($item['insumo']); ?></div>
                                    <small class="text-muted">Unidad: <?php echo $item['unidad']; ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark"><?php echo $item['tipo']; ?></span></td>
                                <td>
                                    <strong class="<?php echo $isCritical ? 'text-danger fs-5' : 'text-dark'; ?>">
                                        <?php echo $item['stock']; ?>
                                    </strong>
                                </td>
                                <td><?php echo $item['critico']; ?></td>
                                <td>
                                    <?php if ($isCritical): ?>
                                        <span class="badge bg-danger text-white px-2 py-1"><i class="bi bi-exclamation-octagon-fill"></i> STOCK CRÍTICO</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success px-2 py-1"><i class="bi bi-check-circle"></i> Suficiente</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalReponer<?php echo $item['id']; ?>">
                                        <i class="bi bi-plus-circle me-1"></i> Reponer Lote
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modals for Stock Replenishing -->
<?php foreach ($stockItems as $item): ?>
    <div class="modal fade" id="modalReponer<?php echo $item['id']; ?>" tabindex="-1" aria-labelledby="modalReponerLabel<?php echo $item['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-primary" id="modalReponerLabel<?php echo $item['id']; ?>">
                        <i class="bi bi-box-seam me-1"></i> Reponer Stock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="stock.php" method="POST">
                    <input type="hidden" name="action" value="replenish">
                    <input type="hidden" name="insumo_id" value="<?php echo $item['id']; ?>">
                    <div class="modal-body p-3">
                        <div class="mb-3 text-center">
                            <span class="text-muted d-block">Insumo:</span>
                            <strong class="text-dark fs-6"><?php echo htmlspecialchars($item['insumo']); ?></strong>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Cantidad a Agregar (<?php echo $item['unidad']; ?>)</label>
                            <input type="number" name="qty" class="form-control form-control-custom" placeholder="Ej. 100" min="1" required autofocus>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light p-2">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-sm btn-primary-custom">Aceptar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>

<!-- Toast alerts helper trigger -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'replenished'): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        showNotification('Lote Repuesto', 'Se ha actualizado el stock del insumo de forma correcta.', 'success');
    });
    </script>
<?php endif; ?>
