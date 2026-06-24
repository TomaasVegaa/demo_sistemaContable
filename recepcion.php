<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Initialize session orders if not set
if (!isset($_SESSION['orders'])) {
    $_SESSION['orders'] = [
        1 => [
            'id' => 1,
            'fecha' => date('d/m/Y'),
            'paciente' => 'Juan Pérez',
            'dni' => '32.145.982',
            'obra_social' => 'OSDE Obra Social',
            'analisis' => ['Hemograma Completo', 'Glucemia'],
            'autorizacion' => 'Autorizado',
            'coseguro' => 1500.00,
            'metodo_pago' => 'Efectivo',
            'estado' => 'Pendiente'
        ],
        2 => [
            'id' => 2,
            'fecha' => date('d/m/Y'),
            'paciente' => 'María Rodríguez',
            'dni' => '18.342.109',
            'obra_social' => 'PAMI Instituto',
            'analisis' => ['Orina Completa', 'Uremia'],
            'autorizacion' => 'Autorizado',
            'coseguro' => 0.00,
            'metodo_pago' => '-',
            'estado' => 'Procesado',
            'resultados' => ['Orina Completa' => 'Normal', 'Uremia' => '0.35 g/l']
        ],
        3 => [
            'id' => 3,
            'fecha' => date('d/m/Y'),
            'paciente' => 'Carlos Gómez',
            'dni' => '27.892.431',
            'obra_social' => 'Particular',
            'analisis' => ['Perfil Lipídico Completo'],
            'autorizacion' => 'N/A',
            'coseguro' => 8500.00,
            'metodo_pago' => 'Transferencia',
            'estado' => 'Pendiente'
        ]
    ];
}

// POST Requests (New patient/order admission)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'admit') {
    $paciente = trim($_POST['paciente'] ?? '');
    $dni = trim($_POST['dni'] ?? '');
    $obra_social = trim($_POST['obra_social'] ?? 'Particular');
    $analisis_list = $_POST['analisis'] ?? [];
    $autorizacion = trim($_POST['autorizacion'] ?? 'Pendiente');
    $coseguro = floatval($_POST['coseguro'] ?? 0);
    $metodo_pago = trim($_POST['metodo_pago'] ?? '-');

    $new_id = count($_SESSION['orders']) > 0 ? max(array_keys($_SESSION['orders'])) + 1 : 1;

    $_SESSION['orders'][$new_id] = [
        'id' => $new_id,
        'fecha' => date('d/m/Y'),
        'paciente' => $paciente,
        'dni' => $dni,
        'obra_social' => $obra_social,
        'analisis' => $analisis_list,
        'autorizacion' => $autorizacion,
        'coseguro' => $coseguro,
        'metodo_pago' => $metodo_pago,
        'estado' => 'Pendiente'
    ];

    // INTEGRATION WITH CAJA (Control de Caja):
    // Register the coseguro or particular charge in cash movements session
    if ($coseguro > 0) {
        if (!isset($_SESSION['caja_moves'])) {
            $_SESSION['caja_moves'] = [
                ['id' => 1, 'concepto' => 'Cobro Prestaciones Laboratorio OSDE', 'tipo' => 'Ingreso', 'medio' => 'Transferencia', 'monto' => 450000, 'hora' => '10:45'],
                ['id' => 2, 'concepto' => 'Pago Proveedor - Insumos Médicos', 'tipo' => 'Egreso', 'medio' => 'Transferencia', 'monto' => 250000, 'hora' => '11:15'],
                ['id' => 3, 'concepto' => 'Cobro Consulta Particular Dr. Gómez', 'tipo' => 'Ingreso', 'medio' => 'Efectivo', 'monto' => 85000, 'hora' => '14:30'],
                ['id' => 4, 'concepto' => 'Compra Artículos de Librería Oficina', 'tipo' => 'Egreso', 'medio' => 'Efectivo', 'monto' => 12500, 'hora' => '16:00'],
                ['id' => 5, 'concepto' => 'Cobro Dr. Martínez Cta. Cte.', 'tipo' => 'Ingreso', 'medio' => 'Transferencia', 'monto' => 120000, 'hora' => '16:45']
            ];
        }
        $new_caja_id = count($_SESSION['caja_moves']) > 0 ? max(array_column($_SESSION['caja_moves'], 'id')) + 1 : 1;
        $_SESSION['caja_moves'][] = [
            'id' => $new_caja_id,
            'concepto' => 'Cobro Coseguro Lab: ' . $paciente . ' (' . $obra_social . ')',
            'tipo' => 'Ingreso',
            'medio' => $metodo_pago,
            'monto' => $coseguro,
            'hora' => date('H:i')
        ];
    }

    header("Location: recepcion.php?msg=admitted&ticket_id=" . $new_id);
    exit;
}

$orders = $_SESSION['orders'];

$pageTitle = "Recepción y Admisión de Pacientes";
$activePage = "recepcion";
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
                <h4 class="fw-bold mb-0">Recepción y Admisión</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Admisión rápida de pacientes, carga de órdenes y cobro de coseguros</p>
            </div>
        </div>
    </nav>

    <!-- Content Split Row -->
    <div class="row">
        <!-- Admission Form Card -->
        <div class="col-lg-5">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5><i class="bi bi-person-badge me-2 text-primary"></i>Nueva Admisión</h5>
                </div>
                <div class="card-body-custom">
                    <form action="recepcion.php" method="POST" id="formAdmision">
                        <input type="hidden" name="action" value="admit">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nombre Completo del Paciente</label>
                            <input type="text" name="paciente" class="form-control form-control-custom" placeholder="Ej. Juan Pérez" required>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">DNI</label>
                                <input type="text" name="dni" class="form-control form-control-custom" placeholder="Ej. 30.123.456" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Obra Social / Cobertura</label>
                                <select name="obra_social" id="selectObraSocial" class="form-select form-control-custom" required onchange="calculateCoseguro()">
                                    <option value="Particular">Particular (Sin obra social)</option>
                                    <option value="OSDE Obra Social">OSDE Obra Social</option>
                                    <option value="Swiss Medical S.A.">Swiss Medical S.A.</option>
                                    <option value="Galeno Argentina">Galeno Argentina</option>
                                    <option value="PAMI Instituto">PAMI Instituto</option>
                                </select>
                            </div>
                        </div>

                        <!-- Prácticas Bioquímicas Checkboxes -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block" style="font-size: 0.85rem;">Estudios Solicitados</label>
                            <div class="row g-2 px-1">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input estudio-check" type="checkbox" name="analisis[]" value="Hemograma Completo" id="checkHemo" data-costo="3500" checked onchange="calculateCoseguro()">
                                        <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="checkHemo">Hemograma C. ($3.500)</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input estudio-check" type="checkbox" name="analisis[]" value="Glucemia" id="checkGluco" data-costo="1500" onchange="calculateCoseguro()">
                                        <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="checkGluco">Glucemia ($1.500)</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input estudio-check" type="checkbox" name="analisis[]" value="Orina Completa" id="checkOrina" data-costo="2200" onchange="calculateCoseguro()">
                                        <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="checkOrina">Orina Completa ($2.200)</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input estudio-check" type="checkbox" name="analisis[]" value="Perfil Lipídico Completo" id="checkLipid" data-costo="5500" onchange="calculateCoseguro()">
                                        <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="checkLipid">Perfil Lipídico ($5.500)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Autorización y Cobro -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Autorización Cobertura</label>
                                <select name="autorizacion" id="selectAutorizado" class="form-select form-control-custom" required>
                                    <option value="Autorizado">Autorizado por O.S.</option>
                                    <option value="Pendiente de Validación">Pendiente de Validar</option>
                                    <option value="N/A">N/A (Particular)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Medio de Pago</label>
                                <select name="metodo_pago" class="form-select form-control-custom" required>
                                    <option value="Efectivo">Efectivo</option>
                                    <option value="Transferencia">Transferencia</option>
                                    <option value="Tarjeta de Débito">Tarjeta Débito</option>
                                    <option value="-">Sin costo (PAMI)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Coseguro Calc Card -->
                        <div class="bg-light p-3 rounded mb-4 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted d-block" style="font-size: 0.8rem;">TOTAL A COBRAR EN CAJA:</span>
                                <small id="coseguroLabelDetail" class="text-muted" style="font-size: 0.75rem;">Particular: 100% de la orden</small>
                            </div>
                            <h4 class="fw-bold text-primary mb-0">$<span id="coseguroSpan">3500</span></h4>
                            <input type="hidden" name="coseguro" id="inputCoseguro" value="3500">
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="bi bi-person-check-fill me-1"></i> Cobrar y Admitir Paciente
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Patients Queue Card -->
        <div class="col-lg-7">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5><i class="bi bi-clock-history me-2 text-primary"></i>Pacientes Admitidos Hoy</h5>
                    <span class="badge bg-light text-dark">Cola de Espera</span>
                </div>
                <div class="card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>DNI</th>
                                    <th>Cobertura</th>
                                    <th>Estudios</th>
                                    <th>Coseguro</th>
                                    <th>Autorización</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($order['paciente']); ?></div>
                                            <small class="text-muted" style="font-size: 0.75rem;"><?php echo $order['fecha']; ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($order['dni']); ?></td>
                                        <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($order['obra_social']); ?></span></td>
                                        <td>
                                            <ul class="list-unstyled mb-0 ps-0" style="font-size: 0.8rem;">
                                                <?php foreach ($order['analisis'] as $estudio): ?>
                                                    <li><i class="bi bi-dash text-primary"></i> <?php echo htmlspecialchars($estudio); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </td>
                                        <td class="fw-bold text-primary">
                                            $<?php echo number_format($order['coseguro'], 2, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <?php if ($order['autorizacion'] === 'Autorizado'): ?>
                                                <span class="badge bg-success-subtle text-success"><i class="bi bi-check"></i> Autorizado</span>
                                            <?php elseif ($order['autorizacion'] === 'Pendiente de Validación'): ?>
                                                <span class="badge bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i> Pendiente</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($order['estado'] === 'Pendiente'): ?>
                                                <span class="badge-status danger"><i class="bi bi-clock"></i> Pendiente</span>
                                            <?php else: ?>
                                                <span class="badge-status success"><i class="bi bi-check-circle"></i> Procesado</span>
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
    </div>
</div>

<!-- Modal: Impresión de Ticket de Caja (Admitido) -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'admitted' && isset($_GET['ticket_id'])): 
    $ticket_id = intval($_GET['ticket_id']);
    if (isset($orders[$ticket_id])):
        $t = $orders[$ticket_id];
?>
<div class="modal fade" id="modalTicketAdmision" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h6 class="modal-title fw-bold text-primary"><i class="bi bi-printer-fill me-2"></i>Imprimiendo Comprobante</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 text-center" style="font-family: monospace; font-size: 0.85rem;">
                <div class="fw-bold fs-6">CONFIMED LAB</div>
                <div>Calle 27 de Abril 129, Córdoba</div>
                <div>D.N.I: <?php echo htmlspecialchars($t['dni']); ?></div>
                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                <div class="text-start">
                    <div><strong>Paciente:</strong> <?php echo htmlspecialchars($t['paciente']); ?></div>
                    <div><strong>Cobertura:</strong> <?php echo htmlspecialchars($t['obra_social']); ?></div>
                    <div><strong>Fecha:</strong> <?php echo $t['fecha']; ?></div>
                    <div><strong>Estudios:</strong></div>
                    <?php foreach ($t['analisis'] as $est): ?>
                        <div> - <?php echo htmlspecialchars($est); ?></div>
                    <?php endforeach; ?>
                </div>
                <hr style="border-top: 1px dashed #000; margin: 10px 0;">
                <div class="d-flex justify-content-between">
                    <span><strong>TICKET CAJA:</strong></span>
                    <span><strong>$<?php echo number_format($t['coseguro'], 2, ',', '.'); ?></strong></span>
                </div>
                <div class="text-muted text-center" style="font-size: 0.75rem; margin-top: 10px;">
                    Conserve este ticket para retirar resultados
                </div>
            </div>
            <div class="modal-footer bg-light border-0 p-2">
                <button type="button" class="btn btn-sm btn-primary-custom w-100" data-bs-dismiss="modal">Aceptar e Imprimir</button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ticketModal = new bootstrap.Modal(document.getElementById('modalTicketAdmision'));
    ticketModal.show();
});
</script>
<?php endif; endif; ?>

<script>
function calculateCoseguro() {
    const selectObraSocial = document.getElementById('selectObraSocial');
    const selectAutorizado = document.getElementById('selectAutorizado');
    const selectValue = selectObraSocial.value;
    
    // Sum checkbox values
    const checkboxes = document.querySelectorAll('.estudio-check');
    let totalCost = 0;
    checkboxes.forEach(chk => {
        if (chk.checked) {
            totalCost += parseFloat(chk.getAttribute('data-costo'));
        }
    });

    let coseguro = 0;
    let detail = '';

    if (selectValue === 'Particular') {
        coseguro = totalCost; // Particular pays everything
        detail = 'Particular: 100% de la orden';
        selectAutorizado.value = 'N/A';
    } else if (selectValue === 'PAMI Instituto') {
        coseguro = 0; // PAMI is fully covered (zero coseguro)
        detail = 'PAMI: Cubierto al 100%';
        selectAutorizado.value = 'Autorizado';
    } else {
        // Obra social like OSDE, Swiss, Galeno has a standard $1.500 copay per practice
        let count = 0;
        checkboxes.forEach(chk => {
            if (chk.checked) count++;
        });
        coseguro = count * 1500; // $1.500 copay per practice
        detail = 'Coseguro Copago: $1.500 por práctica';
        selectAutorizado.value = 'Autorizado';
    }

    document.getElementById('coseguroSpan').textContent = coseguro;
    document.getElementById('inputCoseguro').value = coseguro;
    document.getElementById('coseguroLabelDetail').textContent = detail;
}

document.addEventListener('DOMContentLoaded', function() {
    calculateCoseguro();
});
</script>

<?php include 'includes/footer.php'; ?>

<!-- Toast alerts helper trigger -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'admitted'): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        showNotification('Admisión Exitosa', 'El paciente ha sido ingresado en el circuito bioquímico y ticket de coseguro emitido.', 'success');
    });
    </script>
<?php endif; ?>
