<?php
$activePage = isset($activePage) ? $activePage : 'dashboard';
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : 'Administrador';

// Define flags for navigation visibility based on roles
$showDashboard = ($userRole === 'Administrador General');
$showLabCircuito = ($userRole === 'Administrador General' || $userRole === 'Sector Laboratorio' || $userRole === 'Sector Confimed');
$showTechnicalLab = ($userRole === 'Administrador General' || $userRole === 'Sector Laboratorio');
$showBillingAndAdmin = ($userRole === 'Administrador General' || $userRole === 'Sector Confimed');
?>
<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="24" height="24" rx="6" fill="#0f4c81"/>
            <path d="M12 6V18M6 12H18" stroke="white" stroke-width="3" stroke-linecap="round"/>
            <circle cx="12" cy="12" r="3" fill="#00a896"/>
        </svg>
        <div>
            <h3 class="lh-1 mb-0">CONFIMED</h3>
            <small class="text-success fw-bold" style="font-size: 0.7rem;">SISTEMA INTEGRAL</small>
        </div>
    </div>

    <ul class="list-unstyled components">
        <?php if ($showDashboard): ?>
            <p class="mb-1">Control Gerencial</p>
            <li class="<?php echo ($activePage == 'dashboard') ? 'active' : ''; ?>">
                <a href="dashboard.php">
                    <i class="bi bi-grid-1x2-fill"></i>
                    Dashboard
                </a>
            </li>
        <?php endif; ?>

        <?php if ($showLabCircuito): ?>
            <p class="mb-1 mt-2">Circuito del Paciente</p>
            <li class="<?php echo ($activePage == 'recepcion') ? 'active' : ''; ?>">
                <a href="recepcion.php">
                    <i class="bi bi-person-badge-fill"></i>
                    Recepción y Admisión
                </a>
            </li>
            
            <?php if ($showTechnicalLab): ?>
                <li class="<?php echo ($activePage == 'laboratorio') ? 'active' : ''; ?>">
                    <a href="laboratorio.php">
                        <i class="bi bi-prescription2"></i>
                        Procesamiento Técnico
                    </a>
                </li>
                <li class="<?php echo ($activePage == 'stock') ? 'active' : ''; ?>">
                    <a href="stock.php">
                        <i class="bi bi-box-seam-fill"></i>
                        Control de Stock
                    </a>
                </li>
                <li class="<?php echo ($activePage == 'resultados') ? 'active' : ''; ?>">
                    <a href="resultados.php">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                        Entrega de Resultados
                    </a>
                </li>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($showBillingAndAdmin): ?>
            <p class="mb-1 mt-2">Facturación y Liquidaciones</p>
            <li class="<?php echo ($activePage == 'facturacion') ? 'active' : ''; ?>">
                <a href="facturacion.php">
                    <i class="bi bi-receipt-cutoff"></i>
                    Facturación Gral. / Analisys
                </a>
            </li>
            <li class="<?php echo ($activePage == 'colegio') ? 'active' : ''; ?>">
                <a href="colegio.php">
                    <i class="bi bi-bank2"></i>
                    Colegio Bioquímicos
                </a>
            </li>

            <p class="mb-1 mt-2">Contabilidad Avanzada</p>
            <li class="<?php echo ($activePage == 'clientes') ? 'active' : ''; ?>">
                <a href="clientes.php">
                    <i class="bi bi-people-fill"></i>
                    Cta. Cte. Clientes
                </a>
            </li>
            <li class="<?php echo ($activePage == 'proveedores') ? 'active' : ''; ?>">
                <a href="proveedores.php">
                    <i class="bi bi-truck-flatbed"></i>
                    Cta. Cte. Proveedores
                </a>
            </li>
            <li class="<?php echo ($activePage == 'caja') ? 'active' : ''; ?>">
                <a href="caja.php">
                    <i class="bi bi-cash-coin"></i>
                    Control de Caja
                </a>
            </li>
            <li class="<?php echo ($activePage == 'impositiva') ? 'active' : ''; ?>">
                <a href="impositiva.php">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    Gestión Impositiva
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-person-fill text-primary"></i>
            </div>
            <div class="lh-sm">
                <div class="fw-bold text-truncate" style="max-width: 140px;"><?php echo htmlspecialchars($userRole); ?></div>
                <small class="text-success" style="font-size: 0.75rem;"><i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> En línea</small>
            </div>
        </div>
        <a href="logout.php" class="btn btn-sm btn-outline-danger w-100 mt-2">
            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
        </a>
    </div>
</nav>
