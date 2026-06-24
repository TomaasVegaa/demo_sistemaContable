<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Redirect Sector Laboratorio since they don't have access to dashboard
if ($_SESSION['role'] === 'Sector Laboratorio') {
    header("Location: recepcion.php");
    exit;
}

// Fallback initializations
if (!isset($_SESSION['orders'])) {
    $_SESSION['orders'] = [];
}
if (!isset($_SESSION['caja_moves'])) {
    $_SESSION['caja_moves'] = [
        ['id' => 1, 'concepto' => 'Cobro Prestaciones Laboratorio OSDE', 'tipo' => 'Ingreso', 'medio' => 'Transferencia', 'monto' => 450000, 'hora' => '10:45'],
        ['id' => 2, 'concepto' => 'Pago Proveedor - Insumos Médicos', 'tipo' => 'Egreso', 'medio' => 'Transferencia', 'monto' => 250000, 'hora' => '11:15'],
        ['id' => 3, 'concepto' => 'Cobro Consulta Particular Dr. Gómez', 'tipo' => 'Ingreso', 'medio' => 'Efectivo', 'monto' => 85000, 'hora' => '14:30'],
        ['id' => 4, 'concepto' => 'Compra Artículos de Librería Oficina', 'tipo' => 'Egreso', 'medio' => 'Efectivo', 'monto' => 12500, 'hora' => '16:00'],
        ['id' => 5, 'concepto' => 'Cobro Dr. Martínez Cta. Cte.', 'tipo' => 'Ingreso', 'medio' => 'Transferencia', 'monto' => 120000, 'hora' => '16:45']
    ];
}
if (!isset($_SESSION['stock'])) {
    $_SESSION['stock'] = [
        1 => ['id' => 1, 'insumo' => 'Reactivo Hemograma (viales)', 'tipo' => 'Reactivo', 'stock' => 120, 'critico' => 30, 'unidad' => 'viales'],
        2 => ['id' => 2, 'insumo' => 'Reactivo Glucemia (viales)', 'tipo' => 'Reactivo', 'stock' => 85, 'critico' => 20, 'unidad' => 'viales'],
        3 => ['id' => 3, 'insumo' => 'Reactivo Colesterol Lipídico (viales)', 'tipo' => 'Reactivo', 'stock' => 18, 'critico' => 25, 'unidad' => 'viales'], 
        4 => ['id' => 4, 'insumo' => 'Tiras Reactivas Orina (u)', 'tipo' => 'Consumible', 'stock' => 350, 'critico' => 100, 'unidad' => 'unidades'],
        5 => ['id' => 5, 'insumo' => 'Agujas Descartables 21G (u)', 'tipo' => 'Consumible', 'stock' => 480, 'critico' => 150, 'unidad' => 'unidades'],
        6 => ['id' => 6, 'insumo' => 'Tubo Ensayo EDTA (u)', 'tipo' => 'Consumible', 'stock' => 290, 'critico' => 80, 'unidad' => 'unidades']
    ];
}

$orders = $_SESSION['orders'];
$cajaMoves = $_SESSION['caja_moves'];
$stock = $_SESSION['stock'];

// 1. Calculate patient admissions today
$totalPacientes = count($orders);

// 2. Calculate dynamic stock critical items count
$criticalStockAlerts = 0;
foreach ($stock as $item) {
    if ($item['stock'] < $item['critico']) {
        $criticalStockAlerts++;
    }
}

// 3. Calculate dynamic cash balance
$totalIngresos = 0;
$totalEgresos = 0;
foreach ($cajaMoves as $move) {
    if ($move['tipo'] === 'Ingreso') {
        $totalIngresos += $move['monto'];
    } else {
        $totalEgresos += $move['monto'];
    }
}
$saldoCaja = $totalIngresos - $totalEgresos;

// 4. Calculate dynamic billing (coseguros + Obras sociales billable value)
$totalBilling = 0;
foreach ($orders as $ord) {
    // Particular pays coseguro as full cost. Non-particular billing to O.S. = $4.500 * count(analisis)
    $particularCost = $ord['coseguro'];
    $osBilled = ($ord['obra_social'] !== 'Particular') ? count($ord['analisis']) * 4500 : 0;
    $totalBilling += $particularCost + $osBilled;
}

$pageTitle = "Panel de Control Gerencial";
$activePage = "dashboard";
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
                <h4 class="fw-bold mb-0">Control Gerencial - CONFIMED</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Vista unificada: Laboratorio, control de inventario y balances financieros</p>
            </div>
        </div>
    </nav>

    <!-- Unified Dashboard Stats -->
    <div class="row">
        <!-- Billing -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card blue">
                <div class="stat-info">
                    <h6>Total Facturado (Mes)</h6>
                    <h2>$<?php echo number_format($totalBilling, 0, ',', '.'); ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-check"></i>
                </div>
            </div>
        </div>

        <!-- Patients admitted -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card teal">
                <div class="stat-info">
                    <h6>Pacientes Admitidos</h6>
                    <h2><?php echo $totalPacientes; ?> órdenes</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-person-heart"></i>
                </div>
            </div>
        </div>

        <!-- Cash Register Balance -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card success">
                <div class="stat-info">
                    <h6>Saldo Caja Diaria</h6>
                    <h2>$<?php echo number_format($saldoCaja, 0, ',', '.'); ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>

        <!-- Stock Warnings -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card <?php echo ($criticalStockAlerts > 0) ? 'danger' : 'blue'; ?>">
                <div class="stat-info">
                    <h6>Alertas de Stock</h6>
                    <h2><?php echo $criticalStockAlerts; ?> alertas</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-2">
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Rendimiento Semanal del Laboratorio</h5>
                    <span class="badge bg-light text-dark">Ingresos vs. Pacientes</span>
                </div>
                <div class="card-body-custom">
                    <canvas id="cashFlowChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Estado Crítico de Insumos</h5>
                </div>
                <div class="card-body-custom" style="max-height: 300px; overflow-y: auto;">
                    <?php 
                    $hasCritical = false;
                    foreach ($stock as $st): 
                        if ($st['stock'] < $st['critico']):
                            $hasCritical = true;
                    ?>
                        <div class="alert alert-danger d-flex align-items-center justify-content-between p-2 mb-2" style="font-size: 0.85rem; border-radius: 8px;">
                            <div>
                                <i class="bi bi-exclamation-octagon-fill text-danger me-1"></i>
                                <strong><?php echo htmlspecialchars($st['insumo']); ?></strong>
                            </div>
                            <span class="badge bg-danger text-white">Stock: <?php echo $st['stock']; ?> / Ref: <?php echo $st['critico']; ?></span>
                        </div>
                    <?php endif; endforeach; ?>
                    
                    <?php if (!$hasCritical): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-shield-check-fill text-success fs-1 mb-2 d-block"></i>
                            El stock de insumos se encuentra en niveles adecuados.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Lab Activity -->
    <div class="row mt-2">
        <div class="col-lg-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Últimos Pacientes Admitidos</h5>
                </div>
                <div class="card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead>
                                <tr class="table-light">
                                    <th>Paciente</th>
                                    <th>Obra Social</th>
                                    <th>Coseguro</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $recentOrders = array_slice(array_reverse($orders), 0, 4);
                                if (count($recentOrders) === 0):
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">No hay admisiones registradas hoy.</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($recentOrders as $ro): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($ro['paciente']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($ro['obra_social']); ?></td>
                                        <td class="fw-semibold text-primary">$<?php echo number_format($ro['coseguro'], 2, ',', '.'); ?></td>
                                        <td>
                                            <?php if ($ro['estado'] === 'Pendiente'): ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pendiente</span>
                                            <?php else: ?>
                                                <span class="badge bg-success text-white"><i class="bi bi-check"></i> Procesado</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Actividades Financieras Recientes</h5>
                </div>
                <div class="card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead>
                                <tr class="table-light">
                                    <th>Hora</th>
                                    <th>Concepto</th>
                                    <th class="text-end">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $recentCaja = array_slice($cajaMoves, 0, 4);
                                foreach ($recentCaja as $rc):
                                ?>
                                    <tr>
                                        <td><?php echo $rc['hora']; ?> hs</td>
                                        <td><?php echo htmlspecialchars($rc['concepto']); ?></td>
                                        <td class="text-end fw-semibold <?php echo ($rc['tipo'] === 'Ingreso') ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo ($rc['tipo'] === 'Ingreso') ? '+' : '-'; ?>$<?php echo number_format($rc['monto'], 2, ',', '.'); ?>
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
</div>

<?php include 'includes/footer.php'; ?>
