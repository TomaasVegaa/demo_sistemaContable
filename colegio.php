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

// Calculate grouped billing for Colegio de Bioquímicos (excluyendo Particulares)
$colegioBilling = [];
$totalBilled = 0;
$totalPrácticas = 0;

foreach ($orders as $ord) {
    if ($ord['obra_social'] !== 'Particular') {
        $os = $ord['obra_social'];
        if (!isset($colegioBilling[$os])) {
            $colegioBilling[$os] = ['count' => 0, 'total' => 0, 'pacientes' => 0];
        }
        
        $cantPrácticas = count($ord['analisis']);
        // Billed value to Obra Social (example: $4.500 per study)
        $costoBilled = $cantPrácticas * 4500; 
        
        $colegioBilling[$os]['pacientes'] += 1;
        $colegioBilling[$os]['count'] += $cantPrácticas;
        $colegioBilling[$os]['total'] += $costoBilled;
        
        $totalBilled += $costoBilled;
        $totalPrácticas += $cantPrácticas;
    }
}

$pageTitle = "Liquidaciones del Colegio de Bioquímicos";
$activePage = "colegio";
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
                <h4 class="fw-bold mb-0">Colegio de Bioquímicos</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Liquidación y facturación masiva mensual de obras sociales agrupadas</p>
            </div>
            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-danger d-flex align-items-center gap-2 bg-white" onclick="exportarColegio('TXT')">
                    <i class="bi bi-file-earmark-arrow-down-fill"></i> Exportar Presentación (TXT)
                </button>
                <button type="button" class="btn btn-primary-custom d-flex align-items-center gap-2" onclick="exportarColegio('PDF')">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Descargar Liquidación (PDF)
                </button>
            </div>
        </div>
    </nav>

    <!-- Alert for Demo context -->
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
        <i class="bi bi-info-circle-fill text-warning fs-3"></i>
        <div>
            <strong class="text-dark">Normativas del Colegio de Bioquímicos:</strong> El sistema agrupa automáticamente todas las prácticas realizadas a través de Obras Sociales durante el mes, descontando coseguros cobrados, y exporta el archivo de facturación consolidadas bajo la codificación de nomencladores del Colegio.
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-white">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">TOTAL FACTURADO COLEGIO</span>
                    <h3 class="fw-bold text-primary mt-1 mb-0">$<?php echo number_format($totalBilled, 2, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-white">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">PRÁCTICAS LIQUIDADAS</span>
                    <h3 class="fw-bold text-success mt-1 mb-0"><?php echo $totalPrácticas; ?> análisis</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-light border-0">
                <div class="card-body-custom py-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">ESTADO PRESENTACIÓN</span>
                    <h4 class="fw-bold text-warning mt-1 mb-0"><i class="bi bi-file-earmark-zip"></i> Borrador Pendiente</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Grouped Table by Obra Social -->
    <div class="card card-custom">
        <div class="card-header-custom">
            <h5><i class="bi bi-bank2 me-2 text-primary"></i>Resumen de Facturación Consolidada</h5>
            <span class="badge bg-light text-dark">Junio 2026</span>
        </div>
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Obra Social / Cobertura</th>
                            <th>Nro. Pacientes</th>
                            <th>Total Prácticas</th>
                            <th class="text-end">Monto Total Billed</th>
                            <th>Nomenclador Exigido</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($colegioBilling) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No se registran prestaciones para Obras Sociales en el periodo.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($colegioBilling as $os => $data): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($os); ?></strong></td>
                                <td><?php echo $data['pacientes']; ?> pacientes</td>
                                <td><?php echo $data['count']; ?> análisis</td>
                                <td class="text-end fw-bold text-primary">$<?php echo number_format($data['total'], 2, ',', '.'); ?></td>
                                <td><span class="badge bg-light text-dark">Nomenclador Único Bioquímico (NUB)</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="showNotification('Información', 'Código Institución Colegio: 4022 | Convenio: Activo', 'success')">
                                        <i class="bi bi-info-circle"></i>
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

<script>
function exportarColegio(formato) {
    showNotification('Generando Liquidación', 'Compilando prestaciones bioquímicas para el Colegio...', 'warning');
    
    setTimeout(() => {
        if (formato === 'TXT') {
            const mockTxtContent = 
                "COLEGIO_BIOQUIMICOS_CORDOBA_062026\n" +
                "OSDE_30546373829_PAC_1_PRAC_2_TOT_9000.00\n" +
                "PAMI_30523849205_PAC_1_PRAC_2_TOT_9000.00\n" +
                "SWIS_30684392813_PAC_0_PRAC_0_TOT_0.00";
            
            const element = document.createElement('a');
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(mockTxtContent));
            element.setAttribute('download', 'LIQ_COLEGIO_BIOQ_062026.txt');
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
            showNotification('Descarga Completada', 'Archivo LIQ_COLEGIO_BIOQ_062026.txt descargado.', 'success');
        } else {
            showNotification('PDF Generado', 'La liquidación en formato PDF se ha enviado a la cola de descargas.', 'success');
        }
    }, 1200);
}
</script>

<?php include 'includes/footer.php'; ?>
