<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Initialize session stock if not set (Punto Clave)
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

// Initialize session orders if not set
if (!isset($_SESSION['orders'])) {
    // Falls back to empty or populates default
    $_SESSION['orders'] = [];
}

// POST Requests (Process Order and deduct stock)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'process') {
    $order_id = intval($_POST['order_id'] ?? 0);
    
    if (isset($_SESSION['orders'][$order_id]) && $_SESSION['orders'][$order_id]['estado'] === 'Pendiente') {
        $order = $_SESSION['orders'][$order_id];
        
        // Deduct materials from stock based on test types
        $deductions = [];
        
        // Every order uses at least 1 needle and 1 tube (if blood-based)
        $isBlood = false;
        foreach ($order['analisis'] as $estudio) {
            if ($estudio === 'Hemograma Completo') {
                $_SESSION['stock'][1]['stock'] = max(0, $_SESSION['stock'][1]['stock'] - 1); // -1 vial of Hemograma
                $deductions[] = 'Reactivo Hemograma: -1 vial';
                $isBlood = true;
            }
            if ($estudio === 'Glucemia') {
                $_SESSION['stock'][2]['stock'] = max(0, $_SESSION['stock'][2]['stock'] - 1); // -1 vial of Glucemia
                $deductions[] = 'Reactivo Glucemia: -1 vial';
                $isBlood = true;
            }
            if ($estudio === 'Perfil Lipídico Completo') {
                $_SESSION['stock'][3]['stock'] = max(0, $_SESSION['stock'][3]['stock'] - 1); // -1 vial of Lipid
                $deductions[] = 'Reactivo Colesterol Lipídico: -1 vial';
                $isBlood = true;
            }
            if ($estudio === 'Orina Completa') {
                $_SESSION['stock'][4]['stock'] = max(0, $_SESSION['stock'][4]['stock'] - 10); // -10 strips
                $deductions[] = 'Tiras Reactivas Orina: -10 unidades';
            }
        }
        
        if ($isBlood) {
            $_SESSION['stock'][5]['stock'] = max(0, $_SESSION['stock'][5]['stock'] - 1); // -1 needle
            $_SESSION['stock'][6]['stock'] = max(0, $_SESSION['stock'][6]['stock'] - 1); // -1 EDTA tube
            $deductions[] = 'Agujas Descartables 21G: -1 unidad';
            $deductions[] = 'Tubo Ensayo EDTA: -1 unidad';
        }

        // Change order state
        $_SESSION['orders'][$order_id]['estado'] = 'Procesado';
        
        // Add random results just to have them loaded for results.php
        $mockResults = [];
        foreach ($order['analisis'] as $estudio) {
            if ($estudio === 'Hemograma Completo') {
                $mockResults['Hemograma Completo'] = 'G.R: 4.8 mill/mm3 | G.B: 6.200 /mm3 | Hgb: 14.2 g/dl';
            } elseif ($estudio === 'Glucemia') {
                $mockResults['Glucemia'] = '0.92 g/l (Valor ref: 0.70 - 1.10)';
            } elseif ($estudio === 'Perfil Lipídico Completo') {
                $mockResults['Perfil Lipídico Completo'] = 'Col. Total: 195 mg/dl | Triglicéridos: 140 mg/dl';
            } else {
                $mockResults[$estudio] = 'Parámetros dentro de los rangos normales';
            }
        }
        $_SESSION['orders'][$order_id]['resultados'] = $mockResults;
        
        // Save deductions log in session to show in the modal
        $_SESSION['last_deductions'] = [
            'paciente' => $order['paciente'],
            'dni' => $order['dni'],
            'prácticas' => implode(', ', $order['analisis']),
            'items' => $deductions
        ];

        header("Location: laboratorio.php?msg=processed");
        exit;
    }
}

$orders = $_SESSION['orders'];

// Filter pending orders
$pendingOrders = array_filter($orders, function($o) {
    return $o['estado'] === 'Pendiente';
});

$pageTitle = "Procesamiento Técnico de Análisis";
$activePage = "laboratorio";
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
                <h4 class="fw-bold mb-0">Procesamiento Técnico</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Worklist del Bioquímico - Ejecución de análisis y descuento automatizado de stock</p>
            </div>
        </div>
    </nav>

    <!-- Info banner for demonstration -->
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
        <i class="bi bi-gear-wide-connected text-info fs-3"></i>
        <div>
            <strong class="text-dark">Descuento de Stock Automatizado (Punto Crítico):</strong> Al hacer clic en *"Procesar y Descontar Stock"*, el sistema analizará qué estudios tiene el paciente, deducirá exactamente los reactivos y descartables consumidos del inventario y mostrará el informe de stock consumido en tiempo real.
        </div>
    </div>

    <!-- Technical Worklist Table -->
    <div class="card card-custom">
        <div class="card-header-custom">
            <h5><i class="bi bi-prescription2 me-2 text-primary"></i>Cola de Análisis Pendientes</h5>
            <span class="badge bg-danger text-white"><?php echo count($pendingOrders); ?> Órdenes esperando</span>
        </div>
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID Orden</th>
                            <th>Paciente</th>
                            <th>DNI / Cobertura</th>
                            <th>Estudios Solicitados</th>
                            <th>Autorización</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pendingOrders) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                                    No hay análisis pendientes de procesamiento en el laboratorio.
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($pendingOrders as $ord): ?>
                            <tr>
                                <td><strong>#00<?php echo $ord['id']; ?></strong></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($ord['paciente']); ?></div>
                                    <small class="text-muted"><?php echo $ord['fecha']; ?></small>
                                </td>
                                <td>
                                    <div>DNI: <?php echo htmlspecialchars($ord['dni']); ?></div>
                                    <span class="badge bg-light text-dark" style="font-size: 0.75rem;"><?php echo htmlspecialchars($ord['obra_social']); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach ($ord['analisis'] as $est): ?>
                                            <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1" style="font-size: 0.8rem;"><i class="bi bi-activity"></i> <?php echo htmlspecialchars($est); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($ord['autorizacion'] === 'Autorizado'): ?>
                                        <span class="badge bg-success-subtle text-success"><i class="bi bi-shield-check"></i> Validado</span>
                                    <?php elseif ($ord['autorizacion'] === 'Pendiente de Validación'): ?>
                                        <span class="badge bg-warning-subtle text-warning"><i class="bi bi-exclamation-triangle"></i> Pendiente</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="laboratorio.php" method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="process">
                                        <input type="hidden" name="order_id" value="<?php echo $ord['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-primary-custom d-flex align-items-center gap-2">
                                            <i class="bi bi-play-circle-fill"></i> Procesar y Descontar Stock
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Detalle de Stock Consumido (Simulación Automatizada) -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'processed' && isset($_SESSION['last_deductions'])): 
    $dec = $_SESSION['last_deductions'];
?>
<div class="modal fade" id="modalDescuentoStock" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-box-seam-fill me-2"></i>¡Stock Descontado con Éxito!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-arrow-down-square-fill fs-2"></i>
                </div>
                <h5 class="fw-bold mb-1">Orden de <?php echo htmlspecialchars($dec['paciente']); ?> procesada</h5>
                <p class="text-muted mb-3" style="font-size: 0.85rem;">Análisis realizados: <strong><?php echo htmlspecialchars($dec['prácticas']); ?></strong></p>
                
                <div class="bg-light p-3 rounded text-start">
                    <div class="fw-bold mb-2 text-primary" style="font-size: 0.85rem;"><i class="bi bi-clipboard-data-fill me-1"></i>Detalle de Insumos Deducidos:</div>
                    <ul class="list-unstyled mb-0" style="font-family: monospace; font-size: 0.85rem;">
                        <?php foreach ($dec['items'] as $item): ?>
                            <li class="text-danger fw-semibold"><i class="bi bi-dash-circle me-1"></i> <?php echo htmlspecialchars($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <a href="stock.php" class="btn btn-outline-primary btn-sm">Ver Inventario General</a>
                <button type="button" class="btn btn-secondary-custom btn-sm" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stockModal = new bootstrap.Modal(document.getElementById('modalDescuentoStock'));
    stockModal.show();
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

<!-- Toast alerts helper trigger -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'processed'): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        showNotification('Análisis Procesado', 'La orden técnica se ha completado e insumos descontados.', 'success');
    });
    </script>
<?php endif; ?>
