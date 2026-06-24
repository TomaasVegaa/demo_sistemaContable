<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Panel Principal";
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
                <h4 class="fw-bold mb-0">Hola, <?php echo htmlspecialchars($_SESSION['role']); ?></h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Bienvenido de nuevo al panel contable de CONFIMED</p>
            </div>
            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="position-relative cursor-pointer" onclick="showNotification('Notificaciones', 'No tienes nuevas notificaciones contables', 'warning')">
                    <i class="bi bi-bell text-secondary fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </div>
                <div class="vr"></div>
                <span class="text-muted d-none d-md-inline" style="font-size: 0.9rem;"><?php echo date('d/m/Y'); ?></span>
            </div>
        </div>
    </nav>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Card: Total Facturado -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card blue">
                <div class="stat-info">
                    <h6>Total Facturado (Mes)</h6>
                    <h2>$4.450.000</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-check"></i>
                </div>
            </div>
        </div>

        <!-- Card: Honorarios pendientes -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card teal">
                <div class="stat-info">
                    <h6>Saldo Cta. Cte. Clientes</h6>
                    <h2>$1.240.000</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>

        <!-- Card: Caja Actual -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card success">
                <div class="stat-info">
                    <h6>Caja Diaria</h6>
                    <h2>$850.320</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>

        <!-- Card: Proveedores pendientes -->
        <div class="col-md-3 col-sm-6">
            <div class="stat-card danger">
                <div class="stat-info">
                    <h6>Cta. Cte. Proveedores</h6>
                    <h2>$640.000</h2>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-diff"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-2">
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Análisis de Ingresos por Unidad de Negocio</h5>
                    <span class="badge bg-light text-dark">Primer Semestre 2026</span>
                </div>
                <div class="card-body-custom">
                    <canvas id="cashFlowChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Actividades Recientes</h5>
                </div>
                <div class="card-body-custom" style="max-height: 300px; overflow-y: auto;">
                    <div class="d-flex align-items-start gap-3 mb-3 border-bottom pb-2">
                        <div class="bg-light-primary rounded p-2 text-primary" style="background: rgba(15, 76, 129, 0.1);">
                            <i class="bi bi-file-earmark-check-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-semibold text-dark">Nueva Factura A Emitida</h6>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Punto de Venta 0002. Obra Social OSDE. Monto: $450.000</p>
                            <small class="text-secondary" style="font-size: 0.75rem;">Hace 10 min</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3 border-bottom pb-2">
                        <div class="bg-light-success rounded p-2 text-success" style="background: rgba(46, 196, 182, 0.1);">
                            <i class="bi bi-cash-stack fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-semibold text-dark">Cobranza Registrada</h6>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Cliente: Dr. Martínez. Transferencia Bancaria: $120.000</p>
                            <small class="text-secondary" style="font-size: 0.75rem;">Hace 1 hora</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3 border-bottom pb-2">
                        <div class="bg-light-danger rounded p-2 text-danger" style="background: rgba(230, 57, 70, 0.1);">
                            <i class="bi bi-box-arrow-down-left fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-semibold text-dark">Pago de Proveedor Registrado</h6>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Proveedor: Droguería del Sol S.A. Pago: $250.000</p>
                            <small class="text-secondary" style="font-size: 0.75rem;">Hace 3 horas</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Row -->
    <div class="row mt-2">
        <div class="col-lg-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Control de Acceso y Sesión</h5>
                </div>
                <div class="card-body-custom">
                    <p style="font-size: 0.9rem;">El sistema registra la actividad de los usuarios según el módulo al que acceden:</p>
                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                        <thead>
                            <tr class="table-light">
                                <th>Usuario</th>
                                <th>Sector</th>
                                <th>Acción</th>
                                <th>Fecha/Hora</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong class="text-dark">admin</strong></td>
                                <td><span class="badge bg-primary">Admin Gral.</span></td>
                                <td>Consulta Cuenta Corriente</td>
                                <td>Hoy 22:15</td>
                            </tr>
                            <tr>
                                <td><strong class="text-dark">laboratorio_1</strong></td>
                                <td><span class="badge bg-info">Laboratorio</span></td>
                                <td>Apertura Caja Diaria</td>
                                <td>Hoy 08:30</td>
                            </tr>
                            <tr>
                                <td><strong class="text-dark">confimed_2</strong></td>
                                <td><span class="badge bg-secondary">Confimed</span></td>
                                <td>Emisión Factura B 0002-0012</td>
                                <td>Ayer 18:45</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5>Vencimientos Impositivos Próximos</h5>
                </div>
                <div class="card-body-custom">
                    <div class="alert alert-warning d-flex align-items-center gap-3 mb-2" role="alert" style="font-size: 0.85rem; border-radius: 8px;">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                        <div>
                            <strong class="text-dark">Presentación Retenciones Sicore:</strong> Vence el 25/06/2026. Faltan 2 días para la exportación automática de TXT.
                        </div>
                    </div>
                    <div class="alert alert-info d-flex align-items-center gap-3 mb-0" role="alert" style="font-size: 0.85rem; border-radius: 8px;">
                        <i class="bi bi-info-circle-fill fs-4 text-info"></i>
                        <div>
                            <strong class="text-dark">Presentación Libro de IVA Digital:</strong> Vence el 05/07/2026. La consulta de comprobantes emitidos está consolidada en el módulo Impositivo.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
