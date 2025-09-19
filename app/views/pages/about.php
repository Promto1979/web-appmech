<!DOCTYPE html>
<html lang="es">
  <head>
    <link rel="icon" type="image/png" href="public/assets/images/favicon.png">
    <title>MECHANIX TALLER AUTOMOTRIZ</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>

    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet"/>

    <link rel="stylesheet" href="public/assets/css/open-iconic-bootstrap.min.css"/>
    <link rel="stylesheet" href="public/assets/css/animate.css"/>

    <!-- 🔹 Corrigido (antes decía publi/assets) -->
    <link rel="stylesheet" href="public/assets/css/owl.carousel.min.css"/>
    <link rel="stylesheet" href="public/assets/css/owl.theme.default.min.css"/>
    <link rel="stylesheet" href="public/assets/css/magnific-popup.css"/>

    <link rel="stylesheet" href="public/assets/css/aos.css"/>
    <link rel="stylesheet" href="public/assets/css/ionicons.min.css"/>

    <link rel="stylesheet" href="public/assets/css/bootstrap-datepicker.css"/>
    <link rel="stylesheet" href="public/assets/css/jquery.timepicker.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/assets/css/flaticon.css"/>
    <link rel="stylesheet" href="public/assets/css/icomoon.css"/>
    
    <link rel="stylesheet" href="public/assets/css/style.css"/>
  </head>

  <body>
    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="/">MECHANIX<span>TALLER AUTOMOTRIZ</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active"><a href="/" class="nav-link">Inicio</a></li>
                    <li class="nav-item"><a href="/about" class="nav-link">Nosotros</a></li>
                    <li class="nav-item"><a href="/services" class="nav-link">Servicios</a></li>
                    <li class="nav-item"><a href="/contact" class="nav-link">Contacto</a></li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>login" class="nav-link"><span class="ion-log-in"></span> Iniciar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- END nav -->

    <section
      class="hero-wrap hero-wrap-2 js-fullheight"
      style="background-image: url('public/assets/images/bg_3.jpg')"
      data-stellar-background-ratio="0.5"
    >
      <div class="overlay"></div>
      <div class="container">
        <div
          class="row no-gutters slider-text js-fullheight align-items-end justify-content-start"
        >
          <div class="col-md-9 ftco-animate pb-5">
            <p class="breadcrumbs">
              <span class="mr-2"
                ><a href="index.html"
                  >Inicio <i class="ion-ios-arrow-forward"></i></a
              ></span>
              <span>Sobre nosotros <i class="ion-ios-arrow-forward"></i></span>
            </p>
            <h1 class="mb-3 bread">Sobre nosotros</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-about">
      <div class="container">
        <div class="row no-gutters">
          <div
            class="col-md-6 p-md-5 img img-2 d-flex justify-content-center align-items-center"
            style="background-image: url('public/assets/images/about.jpg')"
          ></div>
          <div class="col-md-6 wrap-about ftco-animate">
            <div class="heading-section heading-section-white pl-md-5">
              <span class="subheading">Sobre nosotros</span>
              <h2 class="mb-4">Bienvenido a Mechanix</h2>

              <p>
                En <strong>Mechanix</strong> somos un taller mecánico
                especializado en ofrecer soluciones rápidas, confiables y de
                calidad para el mantenimiento y reparación de todo tipo de
                vehículos. Contamos con un equipo de técnicos altamente
                capacitados y comprometidos con la satisfacción de nuestros
                clientes.
              </p>
              <p>
                Nuestra misión es mantener tu vehículo en óptimas condiciones,
                utilizando herramientas de última tecnología y repuestos
                originales para garantizar un servicio seguro y duradero. Ya sea
                para una revisión preventiva, una reparación urgente o la
                personalización de tu automóvil, en Mechanix encontrarás un
                aliado de confianza que cuida de tu vehículo como si fuera
                propio.
              </p>
              <p>
                <a href="#" class="btn btn-primary py-3 px-4">Contactanos</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section testimony-section bg-light">
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-md-7 text-center heading-section ftco-animate">
            <span class="subheading">Testimonios</span>
            <h2 class="mb-3">Clientes Felices</h2>
          </div>
        </div>
        <div class="row ftco-animate">
          <div class="col-md-12">
            <div class="carousel-testimony owl-carousel ftco-owl">
              <div class="item">
                <div class="testimony-wrap rounded text-center py-4 pb-5">
                  <div
                    class="user-img mb-2"
                    style="background-image: url(public/assets/images/person_1.png)"
                  ></div>
                  <div class="text pt-4">
                    <p class="mb-4">
                      Excelente servicio en Mechanix. Mi carro quedó como nuevo
                      y la atención fue muy profesional.
                    </p>
                    <p class="name">Jose Fernandez</p>
                    <span class="position">Ingeniero Civil</span>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap rounded text-center py-4 pb-5">
                  <div
                    class="user-img mb-2"
                    style="background-image: url(public/assets/images/person_1.png)"
                  ></div>
                  <div class="text pt-4">
                    <p class="mb-4">
                      Servicio rápido y confiable. Me explicaron cada detalle
                      del trabajo realizado.
                    </p>
                    <p class="name">Mario Hernandez</p>
                    <span class="position">Deseñador</span>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap rounded text-center py-4 pb-5">
                  <div
                    class="user-img mb-2"
                    style="background-image: url(public/assets/images/person_2.png)"
                  ></div>
                  <div class="text pt-4">
                    <p class="mb-4">
                      Excelente trato y resultados impecables. Mi vehículo quedó
                      perfecto.
                    </p>
                    <p class="name">Margarita Ortega</p>
                    <span class="position">Diseñadora de interiores</span>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap rounded text-center py-4 pb-5">
                  <div
                    class="user-img mb-2"
                    style="background-image: url(public/assets/images/person_2.png)"
                  ></div>
                  <div class="text pt-4">
                    <p class="mb-4">
                      Muy profesionales y responsables. Sin duda volveré a traer
                      mi auto aquí.
                    </p>
                    <p class="name">Juanita Acosta</p>
                    <span class="position">Actriz</span>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap rounded text-center py-4 pb-5">
                  <div
                    class="user-img mb-2"
                    style="background-image: url(public/assets/images/person_2.png)"
                  ></div>
                  <div class="text pt-4">
                    <p class="mb-4">
                      Atención excelente, precios justos y calidad garantizada.
                      Recomendado al 100%.
                    </p>
                    <p class="name">Melisa Puerta</p>
                    <span class="position">Influencer</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-counter ftco-section img bg-light"
      id="section-counter"
    >
      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div
            class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate"
          >
            <div class="block-18">
              <div class="text text-border d-flex align-items-center">
                <strong class="number" data-number="27">0</strong>
                <span>Años <br />de experiencia</span>
              </div>
            </div>
          </div>
          <div
            class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate"
          >
            <div class="block-18">
              <div class="text text-border d-flex align-items-center">
                <strong class="number" data-number="3090">0</strong>
                <span>Total <br />de reparaciones</span>
              </div>
            </div>
          </div>
          <div
            class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate"
          >
            <div class="block-18">
              <div class="text text-border d-flex align-items-center">
                <strong class="number" data-number="2590">0</strong>
                <span>Happy <br />Customers</span>
              </div>
            </div>
          </div>
          <div
            class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate"
          >
            <div class="block-18">
              <div class="text d-flex align-items-center">
                <strong class="number" data-number="3">0</strong>
                <span>Total <br />de sucursales</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">
                <a href="#" class="logo">Taller<span>Mecanico</span></a>
              </h2>
              <p>Mechanix esta comprometido con brindar soluciones confiables,
                rápidas y de alta calidad para todo tipo de vehículos. Contamos
                con un equipo de técnicos calificados, herramientas
                especializadas y tecnología de diagnóstico avanzada.</p>
              <ul
                class="ftco-footer-social list-unstyled float-md-left float-lft mt-5"
              >
                <li class="ftco-animate">
                  <a href="#"><span class="icon-twitter"></span></a>
                </li>
                <li class="ftco-animate">
                  <a href="#"><span class="icon-facebook"></span></a>
                </li>
                <li class="ftco-animate">
                  <a href="#"><span class="icon-instagram"></span></a>
                </li>
                <li class="ftco-animate">
                  <a href="https://www.tiktok.com/@tuusuario" target="_blank">
                    <span class="fab fa-tiktok"></span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Informacion</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Acerca de</a></li>
                <li><a href="#" class="py-2 d-block">Servicios</a></li>
                <li>
                  <a href="#" class="py-2 d-block">Termimos y Condiciones</a>
                </li>
                <li>
                  <a href="#" class="py-2 d-block">Mejor precio garantizado</a>
                </li>
                <li>
                  <a href="#" class="py-2 d-block"
                    >Politica de privacidad &amp; Cookies</a
                  >
                </li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Atencion al cliente</h2>
              <ul class="list-unstyled">
                <li>
                  <a href="#" class="py-2 d-block">Preguntas frecuentes</a>
                </li>
                <li><a href="#" class="py-2 d-block">Opciones de pago</a></li>
                <li>
                  <a href="#" class="py-2 d-block">Consejos para reservar</a>
                </li>
                <li><a href="#" class="py-2 d-block">Como funciona</a></li>
                <li><a href="#" class="py-2 d-block">Contactanos</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Tienes Preguntas?</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li>
                    <span class="icon icon-map-marker"></span
                    ><span class="text"
                      >Calle 127 58 - 78, Niza, Bogota, Colombia</span
                    >
                  </li>
                  <li>
                    <a href="tel:+573023922100">
                      <span class="icon icon-phone"></span>
                      <span class="text">+57 302 392 2100</span>
                    </a>
                  </li>
                  <li>
                    <a href="contact.php"
                      ><span class="icon icon-envelope"></span
                      ><span class="text">info@mechanix.com.co</span></a
                    >
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">
            <p>
              Copyright &copy;
              <script>
                document.write(new Date().getFullYear());
              </script>
              Todos los derechos reservados | www.mechanix.com.co
              <i class="icon-heart color-danger" aria-hidden="true"></i> by
              <a href="https://colorlib.com" target="_blank">joseadev</a>
            </p>
          </div>
        </div>
      </div>
    </footer>

    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen">
      <svg class="circular" width="48px" height="48px">
        <circle
          class="path-bg"
          cx="24"
          cy="24"
          r="22"
          fill="none"
          stroke-width="4"
          stroke="#eeeeee"
        />
        <circle
          class="path"
          cx="24"
          cy="24"
          r="22"
          fill="none"
          stroke-width="4"
          stroke-miterlimit="10"
          stroke="#F96D00"
        />
      </svg>
    </div>

    <script src="public/assets/js/jquery.min.js"></script>
    <script src="public/assets/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="public/assets/js/popper.min.js"></script>
    <script src="public/assets/js/bootstrap.min.js"></script>
    <script src="public/assets/js/jquery.easing.1.3.js"></script>
    <script src="public/assets/js/jquery.waypoints.min.js"></script>
    <script src="public/assets/js/jquery.stellar.min.js"></script>
    <script src="public/assets/js/owl.carousel.min.js"></script>
    <script src="public/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="public/assets/js/aos.js"></script>
    <script src="public/assets/js/jquery.animateNumber.min.js"></script>
    <script src="public/assets/js/bootstrap-datepicker.js"></script>
    <script src="public/assets/js/jquery.timepicker.min.js"></script>
    <script src="public/assets/js/scrollax.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src="public/assets/js/google-map.js"></script>
    <script src="public/assets/js/main.js"></script>
    <script>
      (function(d, t) {
          var v = d.createElement(t), s = d.getElementsByTagName(t)[0];
          v.onload = function() {
            window.voiceflow.chat.load({
              verify: { projectID: '684705044defd962f859d926' },
              url: 'https://general-runtime.voiceflow.com',
              versionID: 'production',
              voice: {
                url: "https://runtime-api.voiceflow.com"
              }
            });
          }
          v.src = "https://cdn.voiceflow.com/widget-next/bundle.mjs"; v.type = "text/javascript"; s.parentNode.insertBefore(v, s);
      })(document, 'script');
    </script>
    </body>
  </html> 
