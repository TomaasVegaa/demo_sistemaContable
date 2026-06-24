<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Gestión Impositiva";
$activePage = "impositiva";
include 'includes/header.php';
include 'includes/sidebar.php';

// Mock withholdings/perceptions list
$taxes = [
    ['id' => 1, 'fecha' => '20/06/2026', 'tipo' => 'Percepción IIBB (3.5%)', 'ref' => 'Factura A 0002-00003421', 'entidad' => 'OSDE Obra Social', 'base' => 450000, 'monto' => 15750],
    ['id' => 2, 'fecha' => '15/06/2026', 'tipo' => 'Retención Ganancias (2.0%)', 'ref' => 'Orden de Pago 0892', 'entidad' => 'Droguería del Sol S.A.', 'base' => 250000, 'monto' => 5000],
    ['id' => 3, 'fecha' => '15/06/2026', 'tipo' => 'Percepción IIBB (3.5%)', 'ref' => 'Factura A 0001-00001095', 'entidad' => 'Swiss Medical S.A.', 'base' => 1200000, 'monto' => 42000],
    ['id' => 4, 'fecha' => '05/06/2026', 'tipo' => 'Retención Ganancias (2.0%)', 'ref' => 'Cobro Recibo 0002-0089', 'entidad' => 'OSDE Obra Social', 'base' => 380000, 'monto' => 7600]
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
                <h4 class="fw-bold mb-0">Gestión Impositiva</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Declaración y exportación de retenciones, percepciones, Libro de IVA Digital y SICORE</p>
            </div>
            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 bg-white" onclick="exportarSicore()">
                    <i class="bi bi-file-earmark-arrow-down-fill text-danger"></i> Exportar SICORE (TXT)
                </button>
                <button type="button" class="btn btn-primary-custom d-flex align-items-center gap-2" onclick="exportarLibroIva()">
                    <i class="bi bi-file-earmark-zip-fill"></i> Exportar Libro IVA Digital (TXT)
                </button>
            </div>
        </div>
    </nav>

    <!-- Info Banner -->
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
        <i class="bi bi-info-circle-fill text-warning fs-3"></i>
        <div>
            <strong class="text-dark">Generador Contable Oficial:</strong> Los botones superiores generan y descargan directamente los archivos estructurados en texto (.TXT) listos para subir al portal de ARCA / AFIP.
        </div>
    </div>

    <!-- Taxes Table -->
    <div class="card card-custom">
        <div class="card-header-custom">
            <h5>Retenciones y Percepciones del Periodo</h5>
            <span class="badge bg-light text-dark">Junio 2026</span>
        </div>
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo Impuesto</th>
                            <th>Comprobante Ref.</th>
                            <th>Cliente / Proveedor</th>
                            <th class="text-end">Base Imponible</th>
                            <th class="text-end">Importe Impuesto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($taxes as $tax): ?>
                            <tr>
                                <td><?php echo $tax['fecha']; ?></td>
                                <td><span class="badge bg-light text-dark fw-semibold"><?php echo htmlspecialchars($tax['tipo']); ?></span></td>
                                <td><strong><?php echo htmlspecialchars($tax['ref']); ?></strong></td>
                                <td><?php echo htmlspecialchars($tax['entidad']); ?></td>
                                <td class="text-end">$<?php echo number_format($tax['base'], 2, ',', '.'); ?></td>
                                <td class="text-end fw-bold text-primary">$<?php echo number_format($tax['monto'], 2, ',', '.'); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="showNotification('Información', 'Código AFIP Impuesto: 217 | Regimen: 74', 'success')"><i class="bi bi-info-circle"></i></button>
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
function downloadFile(filename, content) {
    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(content));
    element.setAttribute('download', filename);
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}

function exportarSicore() {
    showNotification('Exportando SICORE', 'Generando estructura contable de retenciones...', 'success');
    
    // Mock SICORE fixed width format TXT
    const mockSicoreTxt = 
        "01217074202606203054637382900020000342100004500000000001575000\n" +
        "02217088202606153087429104508920000000000000025000000000005000\n" +
        "01217074202606153068439281300010000109500012000000000004200000\n" +
        "01217074202606053054637382900890000000000000038000000000007600";
        
    setTimeout(() => {
        downloadFile('SICORE_CONFIMED_062026.txt', mockSicoreTxt);
        showNotification('Descarga Completada', 'Archivo SICORE_CONFIMED_062026.txt guardado', 'success');
    }, 1200);
}

function exportarLibroIva() {
    showNotification('Exportando Libro IVA Digital', 'Procesando Ventas y Compras del periodo...', 'success');
    
    // Mock Libro IVA Digital Ventas format TXT
    const mockLibroIvaTxt = 
        "20260620010002000034210000342130546373829OSDE Obra Social         000004500000000000000000000094500\n" +
        "20260618060002000034200000342020284928104Particular - Dr Gómez    000000850000000000000000000017850\n" +
        "20260615010001000010950000109530684392813Swiss Medical S.A.       000012000000000000000000000252000";
        
    setTimeout(() => {
        downloadFile('LIBRO_IVA_DIGITAL_VENTAS_062026.txt', mockLibroIvaTxt);
        showNotification('Descarga Completada', 'Archivo LIBRO_IVA_DIGITAL_VENTAS_062026.txt guardado', 'success');
    }, 1200);
}
</script>

<?php include 'includes/footer.php'; ?>
