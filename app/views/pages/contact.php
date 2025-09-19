<?php
// Aseguramos que las variables del controlador estén disponibles
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../../config/config.php';
}
$titulo = $titulo ?? 'Contacto';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/assets/images/favicon.png">
    <title><?= htmlspecialchars($titulo) ?> - MECHANIX</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/open-iconic-bootstrap.min.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/animate.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/owl.carousel.min.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/owl.theme.default.min.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/magnific-popup.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/aos.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/ionicons.min.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/bootstrap-datepicker.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/jquery.timepicker.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/flaticon.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/icomoon.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/style.css"/>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>">MECHANIX<span>TALLER AUTOMOTRIZ</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav">
                <span class="oi oi-menu"></span> Menu
            </button>
            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="<?= BASE_URL ?>" class="nav-link">Inicio</a></li>
                    <li class="nav-item"><a href="<?= BASE_URL ?>about" class="nav-link">Nosotros</a></li>
                    <li class="nav-item"><a href="<?= BASE_URL ?>services" class="nav-link">Servicios</a></li>
                    <li class="nav-item active"><a href="<?= BASE_URL ?>contact" class="nav-link">Contacto</a></li>
                    <li class="nav-item"><a href="<?= BASE_URL ?>login" class="nav-link"><span class="ion-log-in"></span> Iniciar sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('<?= BASE_URL ?>public/assets/images/bg_3.jpg');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="<?= BASE_URL ?>">Inicio <i class="ion-ios-arrow-forward"></i></a></span> <span>Contacto <i class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Información de Contacto</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section contact-section">
        <div class="container">
            <div class="row d-flex mb-5 contact-info">
                <div class="col-md-4">
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3"><span class="icon-map-o"></span></div>
                                <p><span>Dirección:</span> Calle 127 58 - 78, Niza, Bogota, Colombia</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3"><span class="icon-mobile-phone"></span></div>
                                <p><span>Celular:</span> <a href="tel://+573023922100">+57 302 392 2100</a></p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3"><span class="icon-envelope-o"></span></div>
                                <p><span>Correo:</span> <a href="mailto:info@mechanix-auto.me">info@mechanix-auto.me</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 block-9 mb-md-5">
                    <form action="<?= BASE_URL ?>contact" class="bg-light p-5 contact-form" method="POST">
                        <div class="form-group mb-3">
                            <input type="text" name="nombre" class="form-control" placeholder="Aquí su nombre" required>
                        </div>
                        <div class="form-group mb-3">
                            <input type="email" name="correo" class="form-control" placeholder="Aquí su correo" required>
                        </div>
                        <div class="form-group mb-3">
                            <input type="text" name="servicio" class="form-control" placeholder="Servicio solicitado" required>
                        </div>
                        <div class="form-group mb-3">
                            <textarea name="mensaje" cols="30" rows="7" class="form-control" placeholder="Mensaje" required></textarea>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Enviar mensaje" class="btn btn-primary py-3 px-5">
                        </div>
                    </form>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="bg-white">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.339828364511!2d-74.07342202526098!3d4.710901895264148!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f852c068c16eb%3A0xd44abd4761fff126!2zQWMgMTI3ICM1OC03LCBCb2dvdMOh!5e0!3m2!1ses-419!2sco!4v1757192731219!5m2!1ses-419!2sco" width="1100" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="ftco-footer ftco-bg-dark ftco-section">
        <div class="container">
            </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

    <script src="<?= BASE_URL ?>public/assets/js/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/popper.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/bootstrap.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery.easing.1.3.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery.waypoints.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery.stellar.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/owl.carousel.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/aos.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery.animateNumber.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/bootstrap-datepicker.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/jquery.timepicker.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/scrollax.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=TU_API_KEY_AQUI&sensor=false"></script>
    <script src="<?= BASE_URL ?>public/assets/js/google-map.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/main.js"></script>
    <script>
      (function (d, t) {
        var v = d.createElement(t),
          s = d.getElementsByTagName(t)[0];
        v.onload = function () {
          window.voiceflow.chat.load({
            verify: { projectID: "684705044defd962f859d926" },
            url: "https://general-runtime.voiceflow.com",
            versionID: "production",
            voice: {
              url: "https://runtime-api.voiceflow.com",
            },
          });
        };
        v.src = "https://cdn.voiceflow.com/widget-next/bundle.mjs";
        v.type = "text/javascript";
        s.parentNode.insertBefore(v, s);
      })(document, "script");
    </script>
    
    <?php
    // Leer los mensajes flash de la sesión. Es seguro llamarlo de nuevo.
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $error = $_SESSION['flash_error'] ?? '';
    unset($_SESSION['flash_error']);
    $success = $_SESSION['flash_success'] ?? '';
    unset($_SESSION['flash_success']);
    ?>

    <?php if (!empty($error)): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: <?= json_encode($error) ?>,
        });
    </script>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: <?= json_encode($success) ?>,
        });
    </script>
    <?php endif; ?>
</body>
</html>