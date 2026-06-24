<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Control de Caja";
$activePage = "caja";
include 'includes/header.php';
include 'includes/sidebar.php';

// Mock cash moves
$cashMoves = [
    ['id' => 1, 'concepto' => 'Cobro Prestaciones Laboratorio OSDE', 'tipo' => 'Ingreso', 'medio' => 'Transferencia', 'monto' => 450000, 'hora' => '10:45'],
    ['id' => 2, 'concepto' => 'Pago Proveedor - Insumos Médicos', 'tipo' => 'Egreso', 'medio' => 'Transferencia', 'monto' => 250000, 'hora' => '11:15'],
    ['id' => 3, 'concepto' => 'Cobro Consulta Particular Dr. Gómez', 'tipo' => 'Ingreso', 'medio' => 'Efectivo', 'monto' => 85000, 'hora' => '14:30'],
    ['id' => 4, 'concepto' => 'Compra Artículos de Librería Oficina', 'tipo' => 'Egreso', 'medio' => 'Efectivo', 'monto' => 12500, 'hora' => '16:00'],
    ['id' => 5, 'concepto' => 'Cobro Dr. Martínez Cta. Cte.', 'tipo' => 'Ingreso', 'medio' => 'Transferencia', 'monto' => 120000, 'hora' => '16:45']
];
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
                <h4 class="fw-bold mb-0">Control de Caja Diaria</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Seguimiento diario de ingresos, egresos y arqueo contable de fondos</p>
            </div>
            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-danger d-flex align-items-center gap-2 bg-white" onclick="showNotification('Cierre de Caja', 'Arqueo de caja impreso y enviado a administración central.', 'warning')">
                    <i class="bi bi-lock-fill"></i> Realizar Cierre de Caja
                </button>
                <button type="button" class="btn btn-success d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalIngresoEgreso">
                    <i class="bi bi-plus-circle-fill"></i> Registrar Movimiento
                </button>
            </div>
        </div>
    </nav>

    <!-- Cash Stats Row -->
    <div class="row g-4 mb-4">
        <!-- Status Card -->
        <div class="col-md-3">
            <div class="card card-custom h-100 border-start border-success border-4">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">ESTADO CAJA</span>
                    <h4 class="fw-bold text-success mt-1 mb-0"><i class="bi bi-unlock-fill"></i> ABIERTA</h4>
                    <small class="text-muted" style="font-size: 0.75rem;">Operador: <?php echo $_SESSION['username']; ?></small>
                </div>
            </div>
        </div>
        <!-- Ingresos -->
        <div class="col-md-3">
            <div class="card card-custom h-100">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">INGRESOS DEL DÍA</span>
                    <h4 class="fw-bold text-success mt-1 mb-0">$655.000,00</h4>
                </div>
            </div>
        </div>
        <!-- Egresos -->
        <div class="col-md-3">
            <div class="card card-custom h-100">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">EGRESOS DEL DÍA</span>
                    <h4 class="fw-bold text-danger mt-1 mb-0">$262.500,00</h4>
                </div>
            </div>
        </div>
        <!-- Saldo Neto -->
        <div class="col-md-3">
            <div class="card card-custom h-100 bg-light border-0">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">SALDO TOTAL CAJA</span>
                    <h4 class="fw-bold text-primary mt-1 mb-0">$392.500,00</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Row -->
    <div class="row">
        <!-- Table column -->
        <div class="col-lg-12">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Movimientos Registrados Hoy</h5>
                    <span class="badge bg-light text-dark"><?php echo date('d/m/Y'); ?></span>
                </div>
                <div class="card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Hora</th>
                                    <th>Concepto</th>
                                    <th>Medio</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cashMoves as $move): ?>
                                    <tr>
                                        <td><?php echo $move['hora']; ?> hs</td>
                                        <td><strong><?php echo htmlspecialchars($move['concepto']); ?></strong></td>
                                        <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($move['medio']); ?></span></td>
                                        <td>
                                            <?php if ($move['tipo'] === 'Ingreso'): ?>
                                                <span class="badge bg-success-subtle text-success p-2 rounded"><i class="bi bi-arrow-down-left-circle-fill"></i> Ingreso</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger p-2 rounded"><i class="bi bi-arrow-up-right-circle-fill"></i> Egreso</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end fw-bold <?php echo ($move['tipo'] === 'Ingreso') ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo ($move['tipo'] === 'Ingreso') ? '+' : '-'; ?>$<?php echo number_format($move['monto'], 2, ',', '.'); ?>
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

<!-- Modal: Registrar Movimiento -->
<div class="modal fade" id="modalIngresoEgreso" tabindex="-1" aria-labelledby="modalIngresoEgresoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-primary" id="modalIngresoEgresoLabel">
                    <i class="bi bi-plus-circle-fill me-2"></i> Registrar Movimiento de Caja
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formCaja">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Tipo de Operación</label>
                            <select class="form-select form-control-custom" required>
                                <option value="Ingreso">Ingreso (+)</option>
                                <option value="Egreso">Egreso (-)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Medio de Cobro/Pago</label>
                            <select class="form-select form-control-custom" required>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Transferencia">Transferencia Bancaria</option>
                                <option value="Debito">Tarjeta de Débito</option>
                                <option value="Credito">Tarjeta de Crédito</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Concepto del Movimiento</label>
                        <input type="text" class="form-control form-control-custom" placeholder="Ej. Pago de viáticos o Cobro consulta" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Monto / Importe ($)</label>
                        <input type="number" class="form-control form-control-custom" placeholder="Ej. 5000" min="1" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary-custom" onclick="
                    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalIngresoEgreso'));
                    modal.hide();
                    showNotification('Movimiento Registrado', 'El arqueo diario ha sido actualizado', 'success');
                ">
                    <i class="bi bi-save-fill me-1"></i> Registrar
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
