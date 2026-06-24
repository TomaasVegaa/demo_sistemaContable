<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Initialize session providers if not set
if (!isset($_SESSION['providers'])) {
    $_SESSION['providers'] = [
        1 => [
            'id' => 1,
            'name' => 'Droguería del Sol S.A.',
            'cuit' => '30-87429104-5',
            'balance' => 250000,
            'address' => 'Av. Colón 4322, Córdoba',
            'history' => [
                ['fecha' => '15/06/2026', 'concepto' => 'Factura Compra A 4032', 'debe' => 250000, 'haber' => 0, 'saldo' => 250000],
                ['fecha' => '02/06/2026', 'concepto' => 'Orden de Pago 0892', 'debe' => 0, 'haber' => 180000, 'saldo' => 0],
                ['fecha' => '28/05/2026', 'concepto' => 'Factura Compra A 3892', 'debe' => 180000, 'haber' => 0, 'saldo' => 180000]
            ]
        ],
        2 => [
            'id' => 2,
            'name' => 'Siemens Healthcare S.A.',
            'cuit' => '30-61028392-1',
            'balance' => 390000,
            'address' => 'San Martín 1092, Buenos Aires',
            'history' => [
                ['fecha' => '10/06/2026', 'concepto' => 'Servicio Técnico Tomógrafo', 'debe' => 390000, 'haber' => 0, 'saldo' => 390000]
            ]
        ],
        3 => [
            'id' => 3,
            'name' => 'Bioquímica Argentina S.R.L.',
            'cuit' => '30-74928103-2',
            'balance' => 0,
            'address' => '27 de Abril 129, Córdoba',
            'history' => [
                ['fecha' => '05/06/2026', 'concepto' => 'Orden de Pago 0880', 'debe' => 0, 'haber' => 150000, 'saldo' => 0],
                ['fecha' => '01/06/2026', 'concepto' => 'Factura Reactivos A 1024', 'debe' => 150000, 'haber' => 0, 'saldo' => 150000]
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
        $address = trim($_POST['address'] ?? '');
        $balance = floatval($_POST['balance'] ?? 0);
        
        $new_id = count($_SESSION['providers']) > 0 ? max(array_keys($_SESSION['providers'])) + 1 : 1;
        
        // Mock default ledger log if starting with a debt balance
        $history = [];
        if ($balance != 0) {
            $history[] = [
                'fecha' => date('d/m/Y'),
                'concepto' => 'Saldo Inicial Registrado',
                'debe' => $balance,
                'haber' => 0,
                'saldo' => $balance
            ];
        }

        $_SESSION['providers'][$new_id] = [
            'id' => $new_id,
            'name' => $name,
            'cuit' => $cuit,
            'balance' => $balance,
            'address' => $address,
            'history' => $history
        ];
        header("Location: proveedores.php?msg=created");
        exit;
    }

    if ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        if (isset($_SESSION['providers'][$id])) {
            $newBalance = floatval($_POST['balance'] ?? 0);
            $oldBalance = $_SESSION['providers'][$id]['balance'];

            $_SESSION['providers'][$id]['name'] = trim($_POST['name'] ?? '');
            $_SESSION['providers'][$id]['cuit'] = trim($_POST['cuit'] ?? '');
            $_SESSION['providers'][$id]['address'] = trim($_POST['address'] ?? '');
            
            // If balance changed, log adjustment in ledger history
            if ($newBalance !== $oldBalance) {
                $_SESSION['providers'][$id]['balance'] = $newBalance;
                $_SESSION['providers'][$id]['history'][] = [
                    'fecha' => date('d/m/Y'),
                    'concepto' => 'Ajuste de Deuda Cuenta Corriente',
                    'debe' => ($newBalance > $oldBalance) ? ($newBalance - $oldBalance) : 0,
                    'haber' => ($newBalance < $oldBalance) ? ($oldBalance - $newBalance) : 0,
                    'saldo' => $newBalance
                ];
            }
        }
        header("Location: proveedores.php?msg=edited");
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if (isset($_SESSION['providers'][$id])) {
            unset($_SESSION['providers'][$id]);
        }
        header("Location: proveedores.php?msg=deleted");
        exit;
    }

    if ($action === 'pay') {
        $providerId = intval($_POST['provider_id'] ?? 0);
        $amount = floatval($_POST['amount'] ?? 0);
        $method = trim($_POST['method'] ?? 'Transferencia');
        $concept = trim($_POST['concept'] ?? 'Pago parcial');

        if (isset($_SESSION['providers'][$providerId]) && $amount > 0) {
            $oldBalance = $_SESSION['providers'][$providerId]['balance'];
            $newBalance = max(0, $oldBalance - $amount);
            $_SESSION['providers'][$providerId]['balance'] = $newBalance;
            
            // Log transaction in history ledger
            $_SESSION['providers'][$providerId]['history'][] = [
                'fecha' => date('d/m/Y'),
                'concepto' => 'Orden de Pago - ' . htmlspecialchars($concept) . ' (' . htmlspecialchars($method) . ')',
                'debe' => 0,
                'haber' => $amount,
                'saldo' => $newBalance
            ];
        }
        header("Location: proveedores.php?msg=paid");
        exit;
    }
}

$providers = $_SESSION['providers'];

// Calculate summaries dynamically
$totalDebt = 0;
foreach ($providers as $p) {
    $totalDebt += $p['balance'];
}

$pageTitle = "Cuenta Corriente Proveedores";
$activePage = "proveedores";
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
                <h4 class="fw-bold mb-0">Cuenta Corriente de Proveedores</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Gestión de compras, deudas de insumos médicos y órdenes de pago emitidas</p>
            </div>
            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 bg-white" data-bs-toggle="modal" data-bs-target="#modalRegistrarPago">
                    <i class="bi bi-wallet2"></i> Registrar Orden de Pago
                </button>
                <button type="button" class="btn btn-primary-custom d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalNuevoProveedor">
                    <i class="bi bi-truck-flatbed"></i> Alta de Proveedor
                </button>
            </div>
        </div>
    </nav>

    <!-- Overview Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom h-100 bg-white">
                <div class="card-body-custom p-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">DEUDA TOTAL</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0">$<?php echo number_format($totalDebt, 2, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom h-100 bg-white">
                <div class="card-body-custom p-3">
                    <span class="text-muted d-block uppercase" style="font-size: 0.75rem;">A VENCER ESTA SEMANA</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0">$<?php echo number_format($totalDebt * 0.4, 2, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Providers Table -->
    <div class="card card-custom">
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Proveedor</th>
                            <th>CUIT</th>
                            <th>Domicilio Comercial</th>
                            <th>Saldo Pendiente</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($providers) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No hay proveedores registrados en el sistema.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($providers as $provider): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($provider['name']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($provider['cuit']); ?></td>
                                <td><?php echo htmlspecialchars($provider['address']); ?></td>
                                <td>
                                    <strong class="<?php echo ($provider['balance'] > 0) ? 'text-danger' : 'text-muted'; ?>">
                                        $<?php echo number_format($provider['balance'], 2, ',', '.'); ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php if ($provider['balance'] > 0): ?>
                                        <span class="badge-status danger"><i class="bi bi-clock"></i> Deuda Activa</span>
                                    <?php else: ?>
                                        <span class="badge-status success"><i class="bi bi-check-circle"></i> Saldo al Día</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalProveedorCuenta<?php echo $provider['id']; ?>" title="Ledger">
                                            <i class="bi bi-file-text"></i> Ledger
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditarProveedor<?php echo $provider['id']; ?>" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="proveedores.php" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar este proveedor?');" class="d-inline">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $provider['id']; ?>">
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

<!-- Modals for Provider Ledger and Edit -->
<?php foreach ($providers as $provider): ?>
    <!-- Modal: Ledger -->
    <div class="modal fade" id="modalProveedorCuenta<?php echo $provider['id']; ?>" tabindex="-1" aria-labelledby="modalProveedorCuentaLabel<?php echo $provider['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-primary" id="modalProveedorCuentaLabel<?php echo $provider['id']; ?>">
                        <i class="bi bi-file-text-fill me-2"></i> Cuenta Corriente Proveedor: <?php echo htmlspecialchars($provider['name']); ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-3 bg-light p-3 rounded" style="font-size: 0.9rem;">
                        <div class="col-md-6">
                            <span class="text-muted d-block">CUIT:</span>
                            <strong><?php echo $provider['cuit']; ?></strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block">Saldo de Deuda Acumulado:</span>
                            <strong class="text-danger fs-5">$<?php echo number_format($provider['balance'], 2, ',', '.'); ?></strong>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-1"></i> Facturas y Pagos Registrados</h6>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-sm mb-0" style="font-size: 0.85rem;">
                            <thead>
                                <tr class="table-dark">
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th class="text-end">Debe (+)</th>
                                    <th class="text-end">Haber (-)</th>
                                    <th class="text-end">Saldo de la Cuenta</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($provider['history']) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-2">No se registran movimientos en el historial.</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($provider['history'] as $history): ?>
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
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Proveedor -->
    <div class="modal fade" id="modalEditarProveedor<?php echo $provider['id']; ?>" tabindex="-1" aria-labelledby="modalEditarProveedorLabel<?php echo $provider['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-primary" id="modalEditarProveedorLabel<?php echo $provider['id']; ?>">
                        <i class="bi bi-pencil-square me-2"></i> Editar Proveedor
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proveedores.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?php echo $provider['id']; ?>">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Razón Social</label>
                            <input type="text" name="name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($provider['name']); ?>" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">CUIT</label>
                                <input type="text" name="cuit" class="form-control form-control-custom" value="<?php echo htmlspecialchars($provider['cuit']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Saldo de Deuda ($)</label>
                                <input type="number" name="balance" class="form-control form-control-custom" value="<?php echo $provider['balance']; ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Dirección Física</label>
                            <input type="text" name="address" class="form-control form-control-custom" value="<?php echo htmlspecialchars($provider['address']); ?>">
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

<!-- Modal: Registrar Orden de Pago -->
<div class="modal fade" id="modalRegistrarPago" tabindex="-1" aria-labelledby="modalRegistrarPagoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-primary" id="modalRegistrarPagoLabel">
                    <i class="bi bi-wallet2 me-2"></i> Emitir Orden de Pago
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proveedores.php" method="POST">
                <input type="hidden" name="action" value="pay">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Seleccionar Proveedor</label>
                        <select name="provider_id" class="form-select form-control-custom" required>
                            <option value="">Seleccione un proveedor...</option>
                            <?php foreach ($providers as $prov): ?>
                                <option value="<?php echo $prov['id']; ?>"><?php echo htmlspecialchars($prov['name']); ?> (Deuda: $<?php echo number_format($prov['balance'], 2, ',', '.'); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Importe del Pago ($)</label>
                            <input type="number" name="amount" class="form-control form-control-custom" placeholder="Ej. 150000" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Medio de Pago</label>
                            <select name="method" class="form-select form-control-custom" required>
                                <option value="Transferencia Bancaria">Transferencia Bancaria</option>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Concepto / Comprobante Asociado</label>
                        <input type="text" name="concept" class="form-control form-control-custom" placeholder="Ej. Pago parcial Factura 4032" required>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle-fill me-1"></i> Confirmar Pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Registrar Nuevo Proveedor -->
<div class="modal fade" id="modalNuevoProveedor" tabindex="-1" aria-labelledby="modalNuevoProveedorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold text-primary" id="modalNuevoProveedorLabel">
                    <i class="bi bi-truck-flatbed me-2"></i> Alta de Proveedor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proveedores.php" method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Razón Social</label>
                        <input type="text" name="name" class="form-control form-control-custom" placeholder="Ej. Droguería del Sol S.A." required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">CUIT</label>
                            <input type="text" name="cuit" class="form-control form-control-custom" placeholder="30-XXXXXXXX-X" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Saldo Inicial de Deuda ($)</label>
                            <input type="number" name="balance" class="form-control form-control-custom" placeholder="0" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Dirección Física</label>
                        <input type="text" name="address" class="form-control form-control-custom" placeholder="Ej. Av. Colón 4322, Córdoba">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save-fill me-1"></i> Guardar Proveedor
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
            showNotification('Éxito', 'El proveedor ha sido registrado correctamente.', 'success');
        <?php elseif ($_GET['msg'] === 'edited'): ?>
            showNotification('Éxito', 'Los datos del proveedor han sido modificados.', 'success');
        <?php elseif ($_GET['msg'] === 'deleted'): ?>
            showNotification('Eliminado', 'El proveedor ha sido eliminado del sistema.', 'danger');
        <?php elseif ($_GET['msg'] === 'paid'): ?>
            showNotification('Pago Exitoso', 'La orden de pago se registró y descontó del saldo.', 'success');
        <?php endif; ?>
    });
    </script>
<?php endif; ?>
