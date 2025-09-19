<?php
// Aseguramos que BASE_URL esté disponible
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title><?= htmlspecialchars($titulo ?? 'Mechanix Dashboard') ?></title>

    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/assets/images/favicon.png" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="<?= BASE_URL ?>dashboard/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="<?= BASE_URL ?>panel">Mechanix - Operaciones</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="d-flex w-100 justify-content-end me-3">
            <a href="<?= BASE_URL ?>" target="_blank" class="btn btn-outline-light">
                <i class="fas fa-globe me-1"></i> Ir a Página Web
            </a>
        </div>
        <div class="dropdown ms-auto">
            <a class="nav-link dropdown-toggle text-white" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($_SESSION['rol'] ?? 'Usuario') ?> <i class="fas fa-user fa-fw"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="<?= BASE_URL ?>logout">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Centro</div>
                        <a class="nav-link" href="<?= BASE_URL ?>panel">
                            <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>Panel de Control
                        </a>
                        <div class="sb-sidenav-menu-heading">Módulos</div>
                        <a class="nav-link" href="<?= BASE_URL ?>ventas">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-cash-register"></i></div>Ventas
                        </a>
                        <a class="nav-link" href="<?= BASE_URL ?>clientes">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div>Clientes
                        </a>
                        <a class="nav-link" href="<?= BASE_URL ?>vehiculos">
                            <div class="sb-nav-link-icon"><i class="fas fa-car"></i></div>Vehículos
                        </a>
                        <a class="nav-link" href="<?= BASE_URL ?>servicios">
                            <div class="sb-nav-link-icon"><i class="fas fa-wrench"></i></div>Servicios
                        </a>
                        <a class="nav-link" href="<?= BASE_URL ?>empleados">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>Empleados
                        </a>
                        <a class="nav-link" href="<?= BASE_URL ?>proveedores">
                            <div class="sb-nav-link-icon"><i class="fas fa-truck-loading"></i></div>Proveedores
                        </a>
                        <div class="sb-sidenav-menu-heading">Reportes</div>
                        <a class="nav-link" href="<?= BASE_URL ?>graficas">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-pie"></i></div>Gráficas
                        </a>
                        <a class="nav-link" href="<?= BASE_URL ?>informes">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-invoice"></i></div>Informes
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Sesión iniciada como:</div>
                    <?= htmlspecialchars($_SESSION['nombre_completo'] ?? 'Invitado') ?>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <?= $contenido ?>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Derechos Reservados &copy; www.mechanix-auto.me <?php echo date('Y'); ?></div>
                        <div>
                            <a href="#">Política de Privacidad</a>
                            &middot;
                            <a href="#">Términos &amp; Condiciones</a>
                        </div>
                    </div>
                </div>
            </footer>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>dashboard/js/scripts.js"></script>
</body>
</html>