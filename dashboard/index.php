<?php
session_start();

require_once __DIR__ . '/../middleware/auth_middleware.php';

// Verifica si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../public/login.php");
    exit();
}

$nombre = $_SESSION['nombre'] ?? 'empleado';
$modulo = $_GET['modulo'] ?? 'panel';

$mapa_modulos = [
    'panel' => 'panel_control',
    'ventas' => 'ventas',
    'servicios' => 'servicios',
    'clientes' => 'clientes',
    'vehiculos' => 'vehiculos',
    'proveedores' => 'proveedores',
    'empleados' => 'empleados',
    'graficas' => 'graficas',
    'reportes' => 'reportes',
];

$carpeta = $mapa_modulos[$modulo] ?? $modulo;
$archivo_modulo = __DIR__ . "/modulos/{$carpeta}/index_{$modulo}.php";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Mechanix Taller Automotriz</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.php">Mechanix - Operaciones</a>

        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Contenedor para alinear a la derecha -->
        <div class="d-flex ms-auto me-3">
            <!-- Botón Ir a Página Web -->
            <a href="../public/web/index.html" target="_blank" class="btn btn-outline-light me-3">
                <i class="fas fa-globe me-1"></i> Ir a Página Web
            </a>

            <!-- Menú de usuario -->
            <div class="dropdown">
                <a class="nav-link dropdown-toggle text-white" id="navbarDropdown" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <?php echo htmlspecialchars($nombre); ?> <i class="fas fa-user fa-fw"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#">Ajustes</a></li>
                    <li><a class="dropdown-item" href="#">Actividad de inicio</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="../app/views/auth/login.php">Cerrar Sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Centro</div>
                        <a class="nav-link" href="?modulo=panel">
                            <div class="sb-nav-link-icon"><i class="fas fa-home" style="color: #072e72;"></i></div>
                            Panel de Control
                        </a>
                        <div class="sb-sidenav-menu-heading">Módulos</div>
                        <a class="nav-link" href="?modulo=ventas">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-cash-register"
                                    style="color: #072e72;"></i></div>
                            Ventas
                        </a>
                        <a class="nav-link" href="?modulo=servicios">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-screwdriver-wrench"
                                    style="color: #071e46ff;"></i></div>
                            Servicios
                        </a>
                        <a class="nav-link" href="?modulo=clientes">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user" style="color: #072e72;"></i></div>
                            Clientes
                        </a>
                        <a class="nav-link" href="?modulo=vehiculos">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-car-side" style="color: #072e72;"></i>
                            </div>
                            Vehículos
                        </a>
                        <a class="nav-link" href="?modulo=proveedores">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck" style="color: #072e72;"></i>
                            </div>
                            Proveedores
                        </a>
                        <a class="nav-link" href="?modulo=empleados">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-tie" style="color: #072e72;"></i>
                            </div>
                            Empleados
                        </a>

                        <div class="sb-sidenav-menu-heading">Complementos</div>
                        <a class="nav-link" href="?modulo=graficos">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area" style="color: #072e72;"></i>
                            </div>
                            Gráficos
                        </a>
                        <a class="nav-link" href="?modulo=reportes">
                            <div class="sb-nav-link-icon"><i class="fas fa-table" style="color: #072e72;"></i></div>
                            Reportes
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Inicio de sesión como:</div>
                    <?php
                    echo isset($_SESSION['rol'])
                        ? htmlspecialchars(ucfirst($_SESSION['rol']))
                        : 'Invitado';
                    ?>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4 mt-4">
                <?php
                if (file_exists($archivo_modulo)) {
                    include($archivo_modulo);
                } else {
                    echo "<div class='alert alert-warning'>El módulo <strong>" . htmlspecialchars($modulo) . "</strong> no existe o no está disponible.</div>";
                }
                ?>
            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Derechos Reservados &copy; www.mechanix.com</div>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <!-- ✅ Librería moderna de Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>