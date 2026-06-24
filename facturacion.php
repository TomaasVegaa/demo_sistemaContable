<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Facturación y Emisión de Comprobantes";
$activePage = "facturacion";
include 'includes/header.php';
include 'includes/sidebar.php';

// Mock list of clients for the dropdown
$clients = [
    ['id' => 1, 'name' => 'OSDE Obra Social', 'cuit' => '30-54637382-9'],
    ['id' => 2, 'name' => 'Swiss Medical S.A.', 'cuit' => '30-68439281-3'],
    ['id' => 3, 'name' => 'Galeno Argentina', 'cuit' => '30-70894532-1'],
    ['id' => 4, 'name' => 'PAMI Instituto', 'cuit' => '30-52384920-5'],
    ['id' => 5, 'name' => 'Particular - Dr. Roberto Gómez', 'cuit' => '20-28492810-4']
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
                <h4 class="fw-bold mb-0">Administración y Facturación</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Facturación particular, liquidaciones masivas a obras sociales e importador externo</p>
            </div>
            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 bg-white" data-bs-toggle="modal" data-bs-target="#modalImportarAnalisys">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-success"></i> Importar de Analisys (Etapa 1)
                </button>
                <button type="button" class="btn btn-outline-secondary d-flex align-items-center gap-2 bg-white" onclick="facturarMasivo()">
                    <i class="bi bi-layers-half text-primary"></i> Facturación Masiva O.S.
                </button>
                <button type="button" class="btn btn-primary-custom d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalNuevaFactura">
                    <i class="bi bi-plus-circle-fill"></i> Factura Particular
                </button>
            </div>
        </div>
    </nav>

    <!-- Info Alert for Demo -->
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
        <i class="bi bi-arrow-repeat text-info fs-3"></i>
        <div>
            <strong class="text-dark">Integración de Etapa 1 - Software Analisys:</strong> Puedes simular la importación de datos contables directamente desde el archivo exportado por *Analisys* mediante el botón superior. El sistema cargará automáticamente los registros para su facturación en CONFIMED sin duplicar carga de datos.
        </div>
    </div>

    <!-- Filters -->
    <div class="card card-custom">
        <div class="card-body-custom">
            <form class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size: 0.85rem;">Buscar por Nro o Cliente</label>
                    <input type="text" class="form-control form-control-custom" placeholder="Ej. OSDE o 0002-...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size: 0.85rem;">Punto de Venta</label>
                    <select class="form-select form-control-custom">
                        <option value="">Todos los Puntos</option>
                        <option value="1">Punto de Venta 0001 (Confimed)</option>
                        <option value="2">Punto de Venta 0002 (Laboratorio)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size: 0.85rem;">Origen de Datos</label>
                    <select class="form-select form-control-custom">
                        <option value="">Todos los Orígenes</option>
                        <option value="Confimed">Ingresados en CONFIMED</option>
                        <option value="Analisys">Importados de Analisys</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-secondary-custom w-100" onclick="showNotification('Buscando...', 'Filtros aplicados (Demostración)', 'success')">
                        <i class="bi bi-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="card card-custom">
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle" id="invoicesTable">
                    <thead>
                        <tr>
                            <th>Nro. Comprobante</th>
                            <th>Tipo</th>
                            <th>Cliente</th>
                            <th>Fecha Emisión</th>
                            <th>Total</th>
                            <th>Origen</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>0002-00003421</strong></td>
                            <td>Factura A</td>
                            <td>OSDE Obra Social</td>
                            <td>20/06/2026</td>
                            <td>$450.000,00</td>
                            <td><span class="badge bg-primary-subtle text-primary">CONFIMED</span></td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                        </tr>
                        <tr>
                            <td><strong>0002-00003420</strong></td>
                            <td>Factura B</td>
                            <td>Particular - Dr. Roberto Gómez</td>
                            <td>18/06/2026</td>
                            <td>$85.000,00</td>
                            <td><span class="badge bg-primary-subtle text-primary">CONFIMED</span></td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                        </tr>
                        <tr>
                            <td><strong>0001-00001095</strong></td>
                            <td>Factura A</td>
                            <td>Swiss Medical S.A.</td>
                            <td>15/06/2026</td>
                            <td>$1.200.000,00</td>
                            <td><span class="badge bg-success-subtle text-success">Analisys</span></td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                        </tr>
                        <tr>
                            <td><strong>0001-00001094</strong></td>
                            <td>Nota de Crédito A</td>
                            <td>Galeno Argentina</td>
                            <td>12/06/2026</td>
                            <td>$150.000,00</td>
                            <td><span class="badge bg-success-subtle text-success">Analisys</span></td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Importar de Analisys -->
<div class="modal fade" id="modalImportarAnalisys" tabindex="-1" aria-labelledby="modalImportarAnalisysLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-success" id="modalImportarAnalisysLabel">
                    <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i> Importador de Prácticas: Analisys
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center" id="importModalBody">
                <div class="border border-2 border-dashed rounded p-4 mb-3 cursor-pointer bg-light" id="dragDropArea" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-cloud-arrow-up-fill text-success fs-1 mb-2 d-block"></i>
                    <h6>Arrastra aquí el archivo exportado por Analisys</h6>
                    <small class="text-muted">Formatos compatibles: .XLSX, .CSV, .TXT</small>
                    <input type="file" id="fileInput" class="d-none" onchange="mostrarArchivoSeleccionado()">
                </div>
                <div id="fileSelectedDetail" class="text-success fw-bold d-none mb-3">
                    <i class="bi bi-file-earmark-check-fill me-1"></i> <span id="fileNameSpan">practicas_mes_analisys.csv</span>
                </div>
                <button type="button" class="btn btn-success w-100" id="btnProcesarImportacion" onclick="iniciarImportacion()" disabled>
                    <i class="bi bi-gear-wide-connected me-1"></i> Procesar e Importar Datos Contables
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Nueva Factura Particular -->
<div class="modal fade" id="modalNuevaFactura" tabindex="-1" aria-labelledby="modalNuevaFacturaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-primary" id="modalNuevaFacturaLabel">
                    <i class="bi bi-receipt-cutoff me-2"></i> Facturación Particular Inmediata
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formFactura">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="selectTipo" class="form-label fw-semibold" style="font-size: 0.85rem;">Tipo de Comprobante</label>
                            <select class="form-select form-control-custom" id="selectTipo" required>
                                <option value="Factura B">Factura B (Particular / Cons. Final)</option>
                                <option value="Factura A">Factura A (Responsable Inscripto)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="selectPunto" class="form-label fw-semibold" style="font-size: 0.85rem;">Punto de Venta</label>
                            <select class="form-select form-control-custom" id="selectPunto" required>
                                <option value="0001">Punto de Venta 0001 (CONFIMED Central)</option>
                                <option value="0002">Punto de Venta 0002 (CONFIMED Laboratorio)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="selectCliente" class="form-label fw-semibold" style="font-size: 0.85rem;">Cliente / Paciente</label>
                        <select class="form-select form-control-custom" id="selectCliente" required>
                            <option value="">Seleccione un particular...</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?php echo $client['id']; ?>"><?php echo htmlspecialchars($client['name']); ?> [CUIT: <?php echo $client['cuit']; ?>]</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="inputMonto" class="form-label fw-semibold" style="font-size: 0.85rem;">Importe Neto Gravado ($)</label>
                            <input type="number" class="form-control form-control-custom" id="inputMonto" placeholder="Ej. 3500" step="0.01" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="selectIva" class="form-label fw-semibold" style="font-size: 0.85rem;">Alícuota IVA</label>
                            <select class="form-select form-control-custom" id="selectIva" required>
                                <option value="21">IVA 21%</option>
                                <option value="10.5">IVA 10.5%</option>
                                <option value="0">Exento</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary-custom" id="btnSubmitFactura">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Autorizar en ARCA
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function mostrarArchivoSeleccionado() {
    const input = document.getElementById('fileInput');
    const dragDropArea = document.getElementById('dragDropArea');
    const detail = document.getElementById('fileSelectedDetail');
    const filename = document.getElementById('fileNameSpan');
    const btn = document.getElementById('btnProcesarImportacion');
    
    if (input.files.length > 0) {
        dragDropArea.classList.add('d-none');
        detail.classList.remove('d-none');
        filename.textContent = input.files[0].name;
        btn.removeAttribute('disabled');
    }
}

function iniciarImportacion() {
    const body = document.getElementById('importModalBody');
    const originalContent = body.innerHTML;
    
    body.innerHTML = `
        <div class="py-4 text-center">
            <div class="spinner-border text-success mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
            <h5 class="fw-bold" id="import-title">Subiendo archivo de Analisys...</h5>
            <p class="text-muted" id="import-desc">Validando estructura y cabecera de datos...</p>
            <div class="progress w-75 mx-auto mt-2" style="height: 6px;">
                <div id="import-progress" class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width: 15%"></div>
            </div>
        </div>
    `;
    
    const steps = [
        { pct: 45, title: 'Analizando código nomenclador...', desc: 'Verificando correspondencia de prestaciones bioquímica...' },
        { pct: 80, title: 'Importando 15 prácticas...', desc: 'Insertando registros de facturación agrupados...' },
        { pct: 100, title: '¡Importación Completada!', desc: '15 comprobantes cargados en CONFIMED listos para facturar.' }
    ];
    
    let current = 0;
    const interval = setInterval(() => {
        if (current < steps.length) {
            const step = steps[current];
            document.getElementById('import-title').textContent = step.title;
            document.getElementById('import-desc').textContent = step.desc;
            document.getElementById('import-progress').style.width = step.pct + '%';
            
            if (step.pct === 100) {
                clearInterval(interval);
                
                setTimeout(() => {
                    // Prepend mock row in table
                    const table = document.querySelector('#invoicesTable tbody');
                    if (table) {
                        const row1 = document.createElement('tr');
                        row1.innerHTML = `
                            <td><strong>0001-00001096</strong></td>
                            <td>Factura A</td>
                            <td>OSDE Obra Social</td>
                            <td><?php echo date('d/m/Y'); ?></td>
                            <td>$680.000,00</td>
                            <td><span class="badge bg-success-subtle text-success">Analisys</span></td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                        `;
                        const row2 = document.createElement('tr');
                        row2.innerHTML = `
                            <td><strong>0001-00001097</strong></td>
                            <td>Factura A</td>
                            <td>Swiss Medical S.A.</td>
                            <td><?php echo date('d/m/Y'); ?></td>
                            <td>$420.000,00</td>
                            <td><span class="badge bg-success-subtle text-success">Analisys</span></td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                        `;
                        table.insertBefore(row2, table.firstChild);
                        table.insertBefore(row1, table.firstChild);
                    }
                    
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalImportarAnalisys'));
                    modal.hide();
                    
                    // Reset modal
                    setTimeout(() => {
                        body.innerHTML = originalContent;
                    }, 500);
                    
                    showNotification('Importación Exitosa', 'Se importaron 15 comprobantes desde Analisys.', 'success');
                }, 1000);
            }
            current++;
        }
    }, 800);
}

function facturarMasivo() {
    showNotification('Facturación Masiva', 'Agrupando prestaciones del mes para OSDE, Swiss Medical y Galeno...', 'warning');
    setTimeout(() => {
        showNotification('Procesando...', 'Enviando lotes a servidores de ARCA...', 'warning');
        setTimeout(() => {
            showNotification('Facturación Exitosa', 'Facturación masiva completada. 3 lotes de Obras Sociales emitidos y enviados al Colegio de Bioquímicos.', 'success');
        }, 1200);
    }, 800);
}
</script>

<?php include 'includes/footer.php'; ?>
