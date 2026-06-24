<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Initialize session clients if not set
if (!isset($_SESSION['clients'])) {
    $_SESSION['clients'] = [
        1 => [
            'id' => 1,
            'name' => 'OSDE Obra Social',
            'cuit' => '30-54637382-9',
            'type' => 'Responsable Inscripto',
            'balance' => 450000,
            'honorary' => 150000,
            'history' => [
                ['fecha' => '20/06/2026', 'concepto' => 'Factura A 0002-00003421', 'debe' => 450000, 'haber' => 0, 'saldo' => 450000],
                ['fecha' => '05/06/2026', 'concepto' => 'Cobro Recibo 0002-0089', 'debe' => 0, 'haber' => 380000, 'saldo' => 0],
                ['fecha' => '01/06/2026', 'concepto' => 'Factura A 0002-00003310', 'debe' => 380000, 'haber' => 0, 'saldo' => 380000]
            ]
        ],
        2 => [
            'id' => 2,
            'name' => 'Swiss Medical S.A.',
            'cuit' => '30-68439281-3',
            'type' => 'Responsable Inscripto',
            'balance' => 790000,
            'honorary' => 200000,
            'history' => [
                ['fecha' => '15/06/2026', 'concepto' => 'Factura A 0001-00001095', 'debe' => 1200000, 'haber' => 0, 'saldo' => 1200000],
                ['fecha' => '10/06/2026', 'concepto' => 'Cobro Recibo 0001-0085', 'debe' => 0, 'haber' => 410000, 'saldo' => 0],
                ['fecha' => '02/06/2026', 'concepto' => 'Factura A 0001-00001040', 'debe' => 410000, 'haber' => 0, 'saldo' => 410000]
            ]
        ],
        3 => [
            'id' => 3,
            'name' => 'Galeno Argentina',
            'cuit' => '30-70894532-1',
            'type' => 'Responsable Inscripto',
            'balance' => 0,
            'honorary' => 180000,
            'history' => [
                ['fecha' => '12/06/2026', 'concepto' => 'Nota de Crédito A 0001-0094', 'debe' => 0, 'haber' => 150000, 'saldo' => 0],
                ['fecha' => '10/06/2026', 'concepto' => 'Factura A 0001-00001092', 'debe' => 150000, 'haber' => 0, 'saldo' => 150000]
            ]
        ],
        4 => [
            'id' => 4,
            'name' => 'PAMI Instituto',
            'cuit' => '30-52384920-5',
            'type' => 'Exento',
            'balance' => -120000,
            'honorary' => 300000,
            'history' => [
                ['fecha' => '08/06/2026', 'concepto' => 'Cobro Recibo 0001-0081', 'debe' => 0, 'haber' => 420000, 'saldo' => -120000],
                ['fecha' => '01/06/2026', 'concepto' => 'Factura B 0001-00001021', 'debe' => 300000, 'haber' => 0, 'saldo' => 300000]
            ]
        ],
        5 => [
            'id' => 5,
            'name' => 'Particular - Dr. Roberto Gómez',
            'cuit' => '20-28492810-4',
            'type' => 'Monotributista',
            'balance' => 120000,
            'honorary' => 85000,
            'history' => [
                ['fecha' => '18/06/2026', 'concepto' => 'Factura B 0002-00003420', 'debe' => 85000, 'haber' => 0, 'saldo' => 120000],
                ['fecha' => '05/06/2026', 'concepto' => 'Factura B 0002-00003312', 'debe' => 35000, 'haber' => 0, 'saldo' => 35000]
            ]
        ]
    ];
}

// POST Requests Router (CRUD Operations)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $cuit = trim($_POST['cuit'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $honorary = floatval($_POST['honorary'] ?? 0);
        $balance = floatval($_POST['balance'] ?? 0);
        
        $new_id = count($_SESSION['clients']) > 0 ? max(array_keys($_SESSION['clients'])) + 1 : 1;
        
        // Mock default ledger log if starting with a balance
        $history = [];
        if ($balance != 0) {
            $history[] = [
                'fecha' => date('d/m/Y'),
                'concepto' => 'Saldo Inicial Registrado',
                'debe' => ($balance > 0) ? $balance : 0,
                'haber' => ($balance < 0) ? abs($balance) : 0,
                'saldo' => $balance
            ];
        }

        $_SESSION['clients'][$new_id] = [
            'id' => $new_id,
            'name' => $name,
            'cuit' => $cuit,
            'type' => $type,
            'balance' => $balance,
            'honorary' => $honorary,
            'history' => $history
        ];
        header("Location: clientes.php?msg=created");
        exit;
    }

    if ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        if (isset($_SESSION['clients'][$id])) {
            $newBalance = floatval($_POST['balance'] ?? 0);
            $oldBalance = $_SESSION['clients'][$id]['balance'];

            $_SESSION['clients'][$id]['name'] = trim($_POST['name'] ?? '');
            $_SESSION['clients'][$id]['cuit'] = trim($_POST['cuit'] ?? '');
            $_SESSION['clients'][$id]['type'] = trim($_POST['type'] ?? '');
            $_SESSION['clients'][$id]['honorary'] = floatval($_POST['honorary'] ?? 0);
            
            // If balance changed, log adjustment in ledger history
            if ($newBalance !== $oldBalance) {
                $_SESSION['clients'][$id]['balance'] = $newBalance;
                $_SESSION['clients'][$id]['history'][] = [
                    'fecha' => date('d/m/Y'),
                    'concepto' => 'Ajuste de Saldo Cuenta Corriente',
                    'debe' => ($newBalance > $oldBalance) ? ($newBalance - $oldBalance) : 0,
                    'haber' => ($newBalance < $oldBalance) ? ($oldBalance - $newBalance) : 0,
                    'saldo' => $newBalance
                ];
            }
        }
        header("Location: clientes.php?msg=edited");
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if (isset($_SESSION['clients'][$id])) {
            unset($_SESSION['clients'][$id]);
        }
        header("Location: clientes.php?msg=deleted");
        exit;
    }
}

$clients = $_SESSION['clients'];

// Calculate summaries dynamically
$totalDebt = 0;
$debtorCount = 0;
foreach ($clients as $c) {
    if ($c['balance'] > 0) {
        $totalDebt += $c['balance'];
        $debtorCount++;
    }
}

$pageTitle = "Cuenta Corriente Clientes";
$activePage = "clientes";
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
                <h4 class="fw-bold mb-0">Cuenta Corriente de Clientes</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Control de deudas, cobros, saldos financieros e historial de movimientos</p>
            </div>
            <div class="ms-auto">
                <button type="button" class="btn btn-primary-custom d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalNuevoCliente">
                    <i class="bi bi-person-plus-fill"></i> Registrar Nuevo Cliente
                </button>
            </div>
        </div>
    </nav>

    <!-- Filters and Summary -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card card-custom h-100">
                <div class="card-body-custom">
                    <h6 class="fw-bold text-primary mb-3">Buscar Cliente</h6>
                    <form class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control form-control-custom" placeholder="Buscar por Razón Social o CUIT...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-control-custom">
                                <option value="">Todos los Estados</option>
                                <option value="deudores">Con Saldo Deudor</option>
                                <option value="al_dia">Al Día / A Favor</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-secondary-custom w-100" onclick="showNotification('Filtros', 'Filtro de búsqueda aplicado', 'success')">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-custom h-100 bg-light border-0">
                <div class="card-body-custom d-flex flex-column justify-content-center">
                    <h6 class="text-muted fw-semibold uppercase" style="font-size: 0.75rem;">DEUDA TOTAL GENERAL</h6>
                    <h2 class="fw-bold text-danger mb-1">$<?php echo number_format($totalDebt, 2, ',', '.'); ?></h2>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Correspondiente a <?php echo $debtorCount; ?> clientes deudores.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Clients Table -->
    <div class="card card-custom">
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>CUIT</th>
                            <th>Condición Fiscal</th>
                            <th>Honorario Base</th>
                            <th>Saldo Actual</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($clients) === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No hay clientes registrados en el sistema.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($client['name']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($client['cuit']); ?></td>
                                <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($client['type']); ?></span></td>
                                <td>$<?php echo number_format($client['honorary'], 2, ',', '.'); ?></td>
                                <td>
                                    <strong class="<?php echo ($client['balance'] > 0) ? 'text-danger' : (($client['balance'] < 0) ? 'text-success' : 'text-muted'); ?>">
                                        $<?php echo number_format($client['balance'], 2, ',', '.'); ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php if ($client['balance'] > 0): ?>
                                        <span class="badge-status danger"><i class="bi bi-exclamation-circle"></i> Deudor</span>
                                    <?php elseif ($client['balance'] < 0): ?>
                                        <span class="badge-status success"><i class="bi bi-plus-circle"></i> A Favor</span>
                                    <?php else: ?>
                                        <span class="badge-status warning"><i class="bi bi-check-circle"></i> Al Día</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEstadoCuenta<?php echo $client['id']; ?>" title="Estado Cuenta">
                                            <i class="bi bi-file-earmark-spreadsheet"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditarCliente<?php echo $client['id']; ?>" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="clientes.php" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar este cliente?');" class="d-inline">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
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

<!-- Modals for Account Ledger Detail and Edit -->
<?php foreach ($clients as $client): ?>
    <!-- Modal: Estado de Cuenta -->
    <div class="modal fade" id="modalEstadoCuenta<?php echo $client['id']; ?>" tabindex="-1" aria-labelledby="modalEstadoCuentaLabel<?php echo $client['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-primary" id="modalEstadoCuentaLabel<?php echo $client['id']; ?>">
                        <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i> Cuenta Corriente: <?php echo htmlspecialchars($client['name']); ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-3 bg-light p-3 rounded">
                        <div class="col-md-4">
                            <span class="text-muted d-block" style="font-size: 0.8rem;">CUIT:</span>
                            <strong style="font-size: 0.95rem;"><?php echo $client['cuit']; ?></strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block" style="font-size: 0.8rem;">Condición Fiscal:</span>
                            <strong style="font-size: 0.95rem;"><?php echo $client['type']; ?></strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block" style="font-size: 0.8rem;">Saldo Pendiente:</span>
                            <strong class="<?php echo ($client['balance'] > 0) ? 'text-danger' : (($client['balance'] < 0) ? 'text-success' : 'text-muted'); ?>" style="font-size: 1.1rem;">
                                $<?php echo number_format($client['balance'], 2, ',', '.'); ?>
                            </strong>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3"><i class="bi bi-clock-history me-1"></i> Historial de Movimientos Recientes</h6>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-sm mb-0" style="font-size: 0.85rem;">
                            <thead>
                                <tr class="table-dark">
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th class="text-end">Debe (+)</th>
                                    <th class="text-end">Haber (-)</th>
                                    <th class="text-end">Saldo acumulado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($client['history']) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-2">No se registran movimientos en el historial.</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($client['history'] as $history): ?>
                                    <tr>
                                        <td><?php echo $history['fecha']; ?></td>
                                        <td><?php echo htmlspecialchars($history['concepto']); ?></td>
                                        <td class="text-end text-danger"><?php echo $history['debe'] > 0 ? '$' . number_format($history['debe'], 2, ',', '.') : '-'; ?></td>
                                        <td class="text-end text-success"><?php echo $history['haber'] > 0 ? '$' . number_format($history['haber'], 2, ',', '.') : '-'; ?></td>
                                        <td class="text-end fw-bold">$<?php echo number_format($history['saldo'], 2, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary" onclick="showNotification('Imprimiendo...', 'Preparando PDF del Estado de Cuenta', 'success')">
                        <i class="bi bi-file-pdf"></i> Exportar PDF
                    </button>
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Cliente -->
    <div class="modal fade" id="modalEditarCliente<?php echo $client['id']; ?>" tabindex="-1" aria-labelledby="modalEditarClienteLabel<?php echo $client['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-primary" id="modalEditarClienteLabel<?php echo $client['id']; ?>">
                        <i class="bi bi-pencil-square me-2"></i> Editar Cliente
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="clientes.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Razón Social / Nombre Comercial</label>
                            <input type="text" name="name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($client['name']); ?>" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">CUIT</label>
                                <input type="text" name="cuit" class="form-control form-control-custom" value="<?php echo htmlspecialchars($client['cuit']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Condición Fiscal</label>
                                <select name="type" class="form-select form-control-custom" required>
                                    <option value="Responsable Inscripto" <?php echo ($client['type'] === 'Responsable Inscripto') ? 'selected' : ''; ?>>Responsable Inscripto</option>
                                    <option value="Monotributista" <?php echo ($client['type'] === 'Monotributista') ? 'selected' : ''; ?>>Monotributista</option>
                                    <option value="Exento" <?php echo ($client['type'] === 'Exento') ? 'selected' : ''; ?>>Exento</option>
                                    <option value="Consumidor Final" <?php echo ($client['type'] === 'Consumidor Final') ? 'selected' : ''; ?>>Consumidor Final</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Honorario Mensual ($)</label>
                                <input type="number" name="honorary" class="form-control form-control-custom" value="<?php echo $client['honorary']; ?>" min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Saldo de Cuenta ($)</label>
                                <input type="number" name="balance" class="form-control form-control-custom" value="<?php echo $client['balance']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light p-3">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-save-fill me-1"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Modal: Registrar Nuevo Cliente -->
<div class="modal fade" id="modalNuevoCliente" tabindex="-1" aria-labelledby="modalNuevoClienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-primary" id="modalNuevoClienteLabel">
                    <i class="bi bi-person-plus-fill me-2"></i> Registrar Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="clientes.php" method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Razón Social / Nombre Comercial</label>
                        <input type="text" name="name" class="form-control form-control-custom" placeholder="Ej. Obra Social OSDE" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">CUIT</label>
                            <input type="text" name="cuit" class="form-control form-control-custom" placeholder="30-XXXXXXXX-X" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Condición Fiscal</label>
                            <select name="type" class="form-select form-control-custom" required>
                                <option value="Responsable Inscripto">Responsable Inscripto</option>
                                <option value="Monotributista">Monotributista</option>
                                <option value="Exento">Exento</option>
                                <option value="Consumidor Final">Consumidor Final</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Honorario Mensual ($)</label>
                            <input type="number" name="honorary" class="form-control form-control-custom" placeholder="Ej. 150000" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Saldo Inicial de Cuenta ($)</label>
                            <input type="number" name="balance" class="form-control form-control-custom" placeholder="0" value="0">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Teléfono de Contacto</label>
                            <input type="text" name="tel" class="form-control form-control-custom" placeholder="Ej. 0351-1524312">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Email del sector Administración</label>
                            <input type="email" name="email" class="form-control form-control-custom" placeholder="Ej. administracion@osde.com.ar">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save-fill me-1"></i> Guardar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Toast alerts helper trigger -->
<?php if (isset($_GET['msg'])): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if ($_GET['msg'] === 'created'): ?>
            showNotification('Éxito', 'El cliente ha sido registrado correctamente.', 'success');
        <?php elseif ($_GET['msg'] === 'edited'): ?>
            showNotification('Éxito', 'Los datos del cliente han sido modificados.', 'success');
        <?php elseif ($_GET['msg'] === 'deleted'): ?>
            showNotification('Eliminado', 'El cliente ha sido eliminado del sistema.', 'danger');
        <?php endif; ?>
    });
    </script>
<?php endif; ?>
