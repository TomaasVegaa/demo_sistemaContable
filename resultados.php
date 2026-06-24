<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Initialize session orders if not set
if (!isset($_SESSION['orders'])) {
    $_SESSION['orders'] = [];
}

$orders = $_SESSION['orders'];

// Filter processed orders (which have results)
$processedOrders = array_filter($orders, function($o) {
    return $o['estado'] === 'Procesado';
});

$pageTitle = "Entrega de Resultados de Análisis";
$activePage = "resultados";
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
                <h4 class="fw-bold mb-0">Entrega de Resultados</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Publicación de informes químicos y envío digital directo a pacientes</p>
            </div>
        </div>
    </nav>

    <!-- Info banner -->
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
        <i class="bi bi-whatsapp text-success fs-3"></i>
        <div>
            <strong class="text-dark">Integración de Envío por WhatsApp/Email:</strong> Simula el despacho de informes firmados digitalmente. Al hacer clic en los botones de envío, el sistema ejecutará la pasarela de notificaciones en tiempo real.
        </div>
    </div>

    <!-- Results Table -->
    <div class="card card-custom">
        <div class="card-header-custom">
            <h5><i class="bi bi-clipboard2-pulse-fill me-2 text-primary"></i>Informes de Prácticas Listos</h5>
            <span class="badge bg-success text-white"><?php echo count($processedOrders); ?> Informes firmados</span>
        </div>
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>DNI</th>
                            <th>Estudios Realizados</th>
                            <th>Resultados cargados</th>
                            <th>Acciones de Despacho</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($processedOrders) === 0): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    No hay análisis procesados listos para entregar.
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($processedOrders as $ord): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($ord['paciente']); ?></div>
                                    <small class="text-muted">Admitido: <?php echo $ord['fecha']; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($ord['dni']); ?></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach ($ord['analisis'] as $est): ?>
                                            <span class="badge bg-light text-dark" style="font-size: 0.75rem;"><i class="bi bi-activity text-primary"></i> <?php echo htmlspecialchars($est); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0 ps-0" style="font-size: 0.8rem;">
                                        <?php if (isset($ord['resultados'])): ?>
                                            <?php foreach ($ord['resultados'] as $est => $res): ?>
                                                <li><strong><?php echo htmlspecialchars($est); ?>:</strong> <span class="text-muted"><?php echo htmlspecialchars($res); ?></span></li>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </ul>
                                </td>
                                <td>
                                    <div class="btn-group gap-1">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPDF<?php echo $ord['id']; ?>" title="Ver Informe PDF">
                                            <i class="bi bi-file-pdf-fill"></i> Ver PDF
                                        </button>
                                        <button class="btn btn-sm btn-outline-success" onclick="simularEnvio('WhatsApp', '<?php echo addslashes($ord['paciente']); ?>', 'DNI <?php echo $ord['dni']; ?>')" title="Enviar por WhatsApp">
                                            <i class="bi bi-whatsapp"></i> WhatsApp
                                        </button>
                                        <button class="btn btn-sm btn-outline-info text-dark" onclick="simularEnvio('Email', '<?php echo addslashes($ord['paciente']); ?>', 'DNI <?php echo $ord['dni']; ?>')" title="Enviar por Email">
                                            <i class="bi bi-envelope"></i> Email
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modals for PDF Viewers -->
<?php foreach ($processedOrders as $ord): ?>
    <div class="modal fade" id="modalPDF<?php echo $ord['id']; ?>" tabindex="-1" aria-labelledby="modalPDFLabel<?php echo $ord['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-primary" id="modalPDFLabel<?php echo $ord['id']; ?>">
                        <i class="bi bi-file-pdf-fill me-1 text-danger"></i> Informe Bioquímico #00<?php echo $ord['id']; ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start bg-white" style="border: 2px solid #eaeaea; font-family: 'Inter', sans-serif;">
                    <!-- Patient metadata header -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h5 class="fw-bold mb-0 text-primary">CONFIMED LAB</h5>
                            <small class="text-muted">Bioquímica Integral</small>
                        </div>
                        <div class="text-end">
                            <span class="d-block" style="font-size: 0.8rem;">Fecha: <?php echo $ord['fecha']; ?></span>
                            <span class="d-block" style="font-size: 0.8rem;">ID: #00<?php echo $ord['id']; ?></span>
                        </div>
                    </div>
                    <div class="mb-4 bg-light p-2 rounded" style="font-size: 0.85rem;">
                        <div><strong>Paciente:</strong> <?php echo htmlspecialchars($ord['paciente']); ?></div>
                        <div><strong>DNI:</strong> <?php echo htmlspecialchars($ord['dni']); ?></div>
                        <div><strong>Cobertura:</strong> <?php echo htmlspecialchars($ord['obra_social']); ?></div>
                    </div>
                    
                    <!-- Laboratory chemical results -->
                    <h6 class="fw-bold mb-2 text-dark"><i class="bi bi-card-list me-1 text-primary"></i>Resultados Analíticos:</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm" style="font-size: 0.85rem;">
                            <thead>
                                <tr class="table-light">
                                    <th>Determinación</th>
                                    <th>Resultado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($ord['resultados'])): ?>
                                    <?php foreach ($ord['resultados'] as $est => $res): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($est); ?></strong></td>
                                            <td><?php echo htmlspecialchars($res); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Doctor's signature -->
                    <div class="d-flex justify-content-end mt-4 pt-3">
                        <div class="text-center" style="font-size: 0.75rem;">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3a/Jon_Kirsch%27s_Signature.png" alt="Firma Bioquímica" style="max-height: 40px;" class="mb-1"><br>
                            <strong>Dra. Ana Soler</strong><br>
                            <span class="text-muted">Bioquímica - M.P. 8493</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 p-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="showNotification('Imprimiendo...', 'Imprimiendo en dispositivo físico...', 'success')">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary-custom" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
function simularEnvio(medio, paciente, dni) {
    showNotification('Iniciando envío', 'Conectando con la pasarela de ' + medio + '...', 'warning');
    
    setTimeout(() => {
        showNotification('Enviando...', 'Despachando informe PDF de ' + paciente + ' (' + dni + ')', 'warning');
        
        setTimeout(() => {
            const extra = (medio === 'WhatsApp') ? 'al celular registrado' : 'al correo electrónico';
            showNotification('Envío Exitoso', 'Informe entregado correctamente a ' + paciente + ' ' + extra + '.', 'success');
        }, 1200);
        
    }, 600);
}
</script>

<?php include 'includes/footer.php'; ?>
