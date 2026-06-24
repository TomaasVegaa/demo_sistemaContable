<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Facturación Electrónica";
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
                <h4 class="fw-bold mb-0">Facturación Electrónica</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Emisión de comprobantes autorizados y conexión con Web Services de ARCA</p>
            </div>
            <div class="ms-auto">
                <button type="button" class="btn btn-primary-custom d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalNuevaFactura">
                    <i class="bi bi-plus-circle-fill"></i> Emitir Nuevo Comprobante
                </button>
            </div>
        </div>
    </nav>

    <!-- Info Alert for Demo -->
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
        <i class="bi bi-shield-fill-check text-info fs-3"></i>
        <div>
            <strong class="text-dark">Simulador de Facturación Activado:</strong> Al emitir un comprobante, el sistema simulará el proceso de autenticación y conexión por Web Service con los servidores de ARCA (ex-AFIP) en tiempo real para autorizar tu comprobante y asignarle un número y CAE.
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
                    <label class="form-label fw-semibold" style="font-size: 0.85rem;">Tipo de Comprobante</label>
                    <select class="form-select form-control-custom">
                        <option value="">Todos</option>
                        <option value="Factura A">Factura A</option>
                        <option value="Factura B">Factura B</option>
                        <option value="Nota de Crédito">Nota de Crédito</option>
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
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>0002-00003421</strong></td>
                            <td>Factura A</td>
                            <td>OSDE Obra Social</td>
                            <td>20/06/2026</td>
                            <td>$450.000,00</td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" title="Imprimir PDF" onclick="showNotification('Descargando PDF', 'Comprobante 0002-00003421 descargado con éxito', 'success')"><i class="bi bi-printer"></i></button>
                                <button class="btn btn-sm btn-outline-secondary" title="Ver Detalle" onclick="showNotification('Información', 'CAE: 76251439810234 | Vencimiento: 30/06/2026', 'success')"><i class="bi bi-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>0002-00003420</strong></td>
                            <td>Factura B</td>
                            <td>Particular - Dr. Roberto Gómez</td>
                            <td>18/06/2026</td>
                            <td>$85.000,00</td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" title="Imprimir PDF" onclick="showNotification('Descargando PDF', 'Comprobante 0002-00003420 descargado con éxito', 'success')"><i class="bi bi-printer"></i></button>
                                <button class="btn btn-sm btn-outline-secondary" title="Ver Detalle" onclick="showNotification('Información', 'CAE: 76251439810232 | Vencimiento: 28/06/2026', 'success')"><i class="bi bi-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>0001-00001095</strong></td>
                            <td>Factura A</td>
                            <td>Swiss Medical S.A.</td>
                            <td>15/06/2026</td>
                            <td>$1.200.000,00</td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" title="Imprimir PDF" onclick="showNotification('Descargando PDF', 'Comprobante 0001-00001095 descargado con éxito', 'success')"><i class="bi bi-printer"></i></button>
                                <button class="btn btn-sm btn-outline-secondary" title="Ver Detalle" onclick="showNotification('Información', 'CAE: 76251439810111 | Vencimiento: 25/06/2026', 'success')"><i class="bi bi-eye"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>0001-00001094</strong></td>
                            <td>Nota de Crédito A</td>
                            <td>Galeno Argentina</td>
                            <td>12/06/2026</td>
                            <td>$150.000,00</td>
                            <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" title="Imprimir PDF" onclick="showNotification('Descargando PDF', 'NC 0001-00001094 descargada con éxito', 'success')"><i class="bi bi-printer"></i></button>
                                <button class="btn btn-sm btn-outline-secondary" title="Ver Detalle" onclick="showNotification('Información', 'CAE: 76251439810098 | Vencimiento: 22/06/2026', 'success')"><i class="bi bi-eye"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Nueva Factura -->
<div class="modal fade" id="modalNuevaFactura" tabindex="-1" aria-labelledby="modalNuevaFacturaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-primary" id="modalNuevaFacturaLabel">
                    <i class="bi bi-receipt-cutoff me-2"></i> Emitir Comprobante Electrónico
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formFactura">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="selectTipo" class="form-label fw-semibold" style="font-size: 0.85rem;">Tipo de Comprobante</label>
                            <select class="form-select form-control-custom" id="selectTipo" required>
                                <option value="Factura A">Factura A</option>
                                <option value="Factura B">Factura B</option>
                                <option value="Nota de Crédito A">Nota de Crédito A</option>
                                <option value="Nota de Débito A">Nota de Débito A</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="selectPunto" class="form-label fw-semibold" style="font-size: 0.85rem;">Punto de Venta</label>
                            <select class="form-select form-control-custom" id="selectPunto" required>
                                <option value="0002">Punto de Venta 0002 (CONFIMED Laboratorio)</option>
                                <option value="0001">Punto de Venta 0001 (CONFIMED Central)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="selectCliente" class="form-label fw-semibold" style="font-size: 0.85rem;">Cliente (Obra Social o Médico)</label>
                        <select class="form-select form-control-custom" id="selectCliente" required>
                            <option value="">Seleccione un cliente...</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?php echo $client['id']; ?>"><?php echo htmlspecialchars($client['name']); ?> [CUIT: <?php echo $client['cuit']; ?>]</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="inputMonto" class="form-label fw-semibold" style="font-size: 0.85rem;">Importe Neto Gravado ($)</label>
                            <input type="number" class="form-control form-control-custom" id="inputMonto" placeholder="Ej. 100000" step="0.01" min="1" required>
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

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="inputConcepto" class="form-label fw-semibold" style="font-size: 0.85rem;">Concepto de Servicios</label>
                            <input type="text" class="form-control form-control-custom" id="inputConcepto" placeholder="Ej. Prestaciones de laboratorio Junio 2026">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Retenciones / Percepciones del Impuesto</label>
                            <div class="pt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="checkIIBB" value="iibb">
                                    <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="checkIIBB">IIBB (3.5%)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="checkGanancias" value="gan">
                                    <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="checkGanancias">Ganancias (2%)</label>
                                </div>
                            </div>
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

<?php include 'includes/footer.php'; ?>
