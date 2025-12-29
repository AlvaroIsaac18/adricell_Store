<?php
include_once("./app/config.php");
include_once("./layout/header_Main.php"); // todo el header con sus respectivas metas etiquetas y links
?>

<body id="top">
    <img src="<?php echo APP_URL ?>public/img/wave.png" alt="Onda decorativa de fondo" class="img-fluid wave-wave" />

    <div class="btn-whasap">
        <a href="#top" id="scrollToTopBtn" class="scroll-to-top-float" style="display: none" aria-label="Volver arriba">
            <i class="bi bi-arrow-up"></i>
        </a>
        <a href="https://wa.me/584121669727" class="whatsapp-float" target="_blank" aria-label="Contactar por WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>

    <header class="navbar-m animate__animated animate__fadeInDown">
        <div class="container-fluid d-flex justify-content-between align-items-center h-100">
            <div class="logo d-flex align-items-center">
                <img src="<?php echo APP_URL ?>public/img/logo.jpg" alt="Logo Adricell" />
                <h4><span>ADRI</span><span>CELL</span></h4>
            </div>

            <div class="menu-btn">
                <i class="bi bi-list open-icon"></i>
                <i class="bi bi-x-lg close-icon none"></i>
            </div>

            <nav class="menu-navbar">
                <ul class="d-flex flex-column flex-md-row align-items-center">
                    <li>
                        <form class="d-flex search-m" role="search">
                            <input type="text" placeholder="Búsqueda de Productos" aria-label="Buscar" />
                            <button class="btn-search-m" type="submit" aria-label="Botón buscar">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                    </li>

                    <li class="item-nav-m">
                        <a href="#"><i class="bi bi-house"></i> Inicio</a>
                    </li>
                    <li class="item-nav-m">
                        <a href="productos.html"><i class="bi bi-box-seam"></i> Productos</a>
                    </li>
                    <li class="item-nav-m">
                        <a href="quienes-somos.html"><i class="bi bi-file-person"></i> Quiénes somos</a>
                    </li>
                    <li class="item-nav-m">
                        <a href="#contact"><i class="bi bi-person-rolodex"></i> Contacto</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="initial-section container animate__animated animate__fadeInDown scroll-effect">
            <div class="row align-items-center h-100 content-hero-wrapper">
                <div class="col-lg-7 col-md-12 text-initial-m">
                    <h1>
                        <span>ADRI</span><span>CELL</span> Tu Conexión de Calidad<br />
                        Encuentra el Móvil Perfecto
                    </h1>
                    <p>
                        En ADRICELL, la confianza es nuestro pilar. Te ofrecemos una
                        amplia variedad de celulares, desde los modelos más avanzados de
                        alta gama hasta opciones económicas y funcionales. Disfruta de una
                        experiencia de compra respaldada por servicio experto y recibe tu
                        nuevo dispositivo con envío seguro a nivel nacional.
                    </p>

                    <button class="btn-m mt-3">
                        <i class="bi bi-star"></i> Ver más
                    </button>

                    <div class="row data-more mt-4 w-100">
                        <div class="col-4 text-center">
                            <h3>160+</h3>
                            <h6>Ventas</h6>
                        </div>
                        <div class="col-4 text-center">
                            <h3>70+</h3>
                            <h6>Envíos</h6>
                        </div>
                        <div class="col-4 text-center">
                            <h3>2</h3>
                            <h6>Sedes</h6>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-12 img-right text-center">
                    <img src="<?php echo APP_URL ?>public/img/celulares.png" alt="Variedad de celulares"
                        class="img-fluid" />
                </div>
            </div>
        </section>

        <section class="container animate__animated animate__fadeInDown very-content scroll-effect">
            <div class="text-center mb-5 section-header">
                <h2>Por Qué ADRICELL es Tu Mejor Elección</h2>
                <p class="mt-3">
                    En ADRICELL, nuestra pasión es conectarte con la tecnología que
                    amas, respaldada por principios que nos definen.
                </p>
            </div>

            <div class="row cards-content justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="value-card text-center">
                        <i class="bi bi-check-circle value-icon"></i>
                        <h4>Calidad & Confianza</h4>
                        <p class="text-muted small">
                            Seleccionamos meticulosamente cada smartphone y accesorio. Con
                            ADRICELL, adquieres no solo un producto, sino la tranquilidad de
                            una compra segura.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="value-card text-center">
                        <i class="bi bi-lightning-charge value-icon"></i>
                        <h4>Variedad de Estilos</h4>
                        <p class="text-muted small">
                            Desde los últimos modelos de alta gama hasta opciones
                            funcionales y accesibles. En ADRICELL, tenemos el móvil ideal
                            esperándote.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="value-card text-center">
                        <i class="bi bi-shield-check value-icon"></i>
                        <h4>Asesoría Experta</h4>
                        <p class="text-muted small">
                            Nuestro equipo de especialistas está listo para guiarte. Recibe
                            atención personalizada y el conocimiento necesario para elegir
                            el dispositivo perfecto.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="marcas-section container scroll-effect">
            <div class="subtitule text-center mb-5">
                <h2>Marcas de Primer Nivel</h2>
                <p>Tecnología en la que puedes confiar</p>
            </div>

            <div class="row text-center card-marcas-content justify-content-center align-items-center g-4 mb-5">
                <div class="col-4 col-md-2 cards-marcas">
                    <img src="<?php echo APP_URL ?>public/img/tecno_logo.jpg" alt="Tecno" class="img-fluid" />
                </div>
                <div class="col-4 col-md-2 cards-marcas">
                    <img src="<?php echo APP_URL ?>public/img/inifinix_logo.png" alt="Infinix" class="img-fluid" />
                </div>
                <div class="col-4 col-md-2 cards-marcas">
                    <img src="<?php echo APP_URL ?>public/img/honor_logo.png" alt="Honor" class="img-fluid" />
                </div>
                <div class="col-4 col-md-2 cards-marcas">
                    <img src="<?php echo APP_URL ?>public/img/samsung.png" alt="Samsung" class="img-fluid" />
                </div>
                <div class="col-4 col-md-2 cards-marcas">
                    <img src="<?php echo APP_URL ?>public/img/redmi.png" alt="Redmi" class="img-fluid" />
                </div>
                <div class="col-4 col-md-2 cards-marcas">
                    <img src="<?php echo APP_URL ?>public/img/Alcatel.jpg" alt="Alcatel" class="img-fluid" />
                </div>
            </div>

            <div class="row justify-content-center g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="product-card mx-auto">
                        <div class="card-image-container">
                            <img src="<?php echo APP_URL ?>public/img/Motorola_g23.jpg" alt="Smartphone Tecno"
                                class="card-image" />
                        </div>
                        <div class="card-content">
                            <p class="card-category">Smartphone</p>
                            <h3 class="card-title">Tecno Spark Pro</h3>
                            <p class="card-location">
                                <i class="bi bi-geo-alt-fill location-icon"></i> Envíos a
                                Nivel Nacional
                            </p>
                            <div class="card-metadata">
                                <div class="metadata-group">
                                    <i class="bi bi-star-fill rating-icon"></i><span>4.5</span>
                                </div>
                                <div class="metadata-group">
                                    <i class="bi bi-heart-fill like-icon"></i><span>99+</span>
                                </div>
                                <div class="metadata-group">
                                    <i class="bi bi-truck shipping-icon"></i><span>Rápido</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="footer-stats">
                                <i class="bi bi-star"></i><span class="count">4.8</span>
                                <i class="bi bi-eye-fill views-icon"></i><span class="count">1.2K</span>
                            </div>
                            <a href="./product-details.html" class="btn-details">Detalles</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="product-card mx-auto">
                        <div class="card-image-container">
                            <img src="<?php echo APP_URL ?>public/img/Tablet.jpg" alt="Smartphone Infinix"
                                class="card-image" />
                        </div>
                        <div class="card-content">
                            <p class="card-category">Smartphone</p>
                            <h3 class="card-title">Infinix Hot 40</h3>
                            <p class="card-location">
                                <i class="bi bi-geo-alt-fill location-icon"></i> Envíos a
                                Nivel Nacional
                            </p>
                            <div class="card-metadata">
                                <div class="metadata-group">
                                    <i class="bi bi-star-fill rating-icon"></i><span>4.8</span>
                                </div>
                                <div class="metadata-group">
                                    <i class="bi bi-heart-fill like-icon"></i><span>150+</span>
                                </div>
                                <div class="metadata-group">
                                    <i class="bi bi-truck shipping-icon"></i><span>Rápido</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="footer-stats">
                                <i class="bi bi-star"></i><span class="count">5.0</span>
                                <i class="bi bi-eye-fill views-icon"></i><span class="count">2.5K</span>
                            </div>
                            <a href="./product-details.html" class="btn-details">Detalles</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="product-card mx-auto">
                        <div class="card-image-container">
                            <img src="<?php echo APP_URL ?>public/img/celular_tecno.PNG" alt="Smartphone Samsung"
                                class="card-image" />
                        </div>
                        <div class="card-content">
                            <p class="card-category">Smartphone</p>
                            <h3 class="card-title">Samsung Galaxy A54</h3>
                            <p class="card-location">
                                <i class="bi bi-geo-alt-fill location-icon"></i> Envíos a
                                Nivel Nacional
                            </p>
                            <div class="card-metadata">
                                <div class="metadata-group">
                                    <i class="bi bi-star-fill rating-icon"></i><span>4.7</span>
                                </div>
                                <div class="metadata-group">
                                    <i class="bi bi-heart-fill like-icon"></i><span>80+</span>
                                </div>
                                <div class="metadata-group">
                                    <i class="bi bi-truck shipping-icon"></i><span>Rápido</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="footer-stats">
                                <i class="bi bi-star"></i><span class="count">4.9</span>
                                <i class="bi bi-eye-fill views-icon"></i><span class="count">900</span>
                            </div>
                            <a href="./product-details.html" class="btn-details">Detalles</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn-m">
                    <a href="./productos.html" class="text-decoration-none">Ver más Productos</a>
                </button>
            </div>
        </section>

        <section class="testimonials-section container-fluid scroll-effect">
            <div class="container">
                <div class="text-center mb-5 section-header">
                    <h2 class="section-title">Lo Que Dicen Nuestros Clientes</h2>
                    <p class="mt-3 text-muted">
                        La satisfacción de la familia ADRICELL es nuestra mejor carta de
                        presentación.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="testimonial-card h-100">
                            <div class="quote-icon"><i class="bi bi-quote"></i></div>
                            <p class="testimonial-text">
                                "Excelente atención. Compré un Tecno Spark y me llegó a
                                Barquisimeto el mismo día. ¡Súper recomendados por su rapidez
                                y seriedad!"
                            </p>
                            <div class="user-info d-flex align-items-center mt-4">
                                <div class="user-avatar-placeholder">JP</div>
                                <div class="ms-3 text-start">
                                    <h5 class="mb-0">José Pérez</h5>
                                    <small class="text-muted">Cliente en Lara</small>
                                    <div class="stars text-warning small">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="testimonial-card h-100">
                            <div class="quote-icon"><i class="bi bi-quote"></i></div>
                            <p class="testimonial-text">
                                "Tenía dudas sobre qué teléfono comprar para gaming económico
                                y me asesoraron genial. El equipo funciona perfecto. Gracias
                                ADRICELL."
                            </p>
                            <div class="user-info d-flex align-items-center mt-4">
                                <div class="user-avatar-placeholder bg-secondary">MR</div>
                                <div class="ms-3 text-start">
                                    <h5 class="mb-0">María Rodríguez</h5>
                                    <small class="text-muted">Cliente en Caracas</small>
                                    <div class="stars text-warning small">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-half"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="testimonial-card h-100">
                            <div class="quote-icon"><i class="bi bi-quote"></i></div>
                            <p class="testimonial-text">
                                "La mejor opción en precios y variedad. El envío fue seguro y
                                el paquete llegó muy bien protegido. Volveré a comprar
                                seguro."
                            </p>
                            <div class="user-info d-flex align-items-center mt-4">
                                <div class="user-avatar-placeholder bg-success">CD</div>
                                <div class="ms-3 text-start">
                                    <h5 class="mb-0">Carlos Díaz</h5>
                                    <small class="text-muted">Cliente en Valencia</small>
                                    <div class="stars text-warning small">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq-guarantee-section container-fluid scroll-effect py-5 bg-light">
            <div class="container">
                <div class="row align-items-start g-5">
                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <div class="benefits-wrapper">
                            <h2 class="mb-4 fw-bold" style="color: var(--color-secundario)">
                                Tu Compra Segura
                            </h2>
                            <p class="mb-4 text-muted">
                                Nos encargamos de que tu experiencia sea transparente y
                                confiable desde el primer clic.
                            </p>

                            <div class="benefit-item d-flex mb-4">
                                <div class="benefit-icon me-3">
                                    <i class="bi bi-truck fs-3" style="color: var(--color-principal)"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold">Envíos Nacionales Seguros</h5>
                                    <p class="small text-muted mb-0">
                                        Trabajamos con Zoom, MRW y Tealca asegurados para que tu
                                        equipo llegue intacto a cualquier parte de Venezuela.
                                    </p>
                                </div>
                            </div>

                            <div class="benefit-item d-flex mb-4">
                                <div class="benefit-icon me-3">
                                    <i class="bi bi-shield-check fs-3" style="color: var(--color-principal)"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold">Garantía Certificada</h5>
                                    <p class="small text-muted mb-0">
                                        Todos nuestros equipos cuentan con garantía por defectos
                                        de fábrica. Te acompañamos en el servicio post-venta.
                                    </p>
                                </div>
                            </div>

                            <div class="benefit-item d-flex">
                                <div class="benefit-icon me-3">
                                    <i class="bi bi-credit-card-2-front fs-3" style="color: var(--color-principal)"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold">Múltiples Métodos de Pago</h5>
                                    <p class="small text-muted mb-0">
                                        Aceptamos Pago Móvil, Transferencias Nacionales, Divisas
                                        en efectivo y Zelle.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <h3 class="mb-4 text-center text-lg-start">
                            Preguntas Frecuentes
                        </h3>
                        <div class="accordion custom-accordion" id="accordionFAQ">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        ¿Tienen tienda física?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        Sí, contamos con <strong>2 sedes físicas</strong> donde
                                        puedes ver los equipos y retirar tu compra personalmente.
                                        Contáctanos para enviarte la ubicación exacta.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        ¿Los equipos son nuevos y originales?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        Absolutamente. En <strong>ADRICELL</strong> solo vendemos
                                        equipos totalmente nuevos, sellados en su caja y 100%
                                        originales con sus accesorios de fábrica.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        ¿Cómo funciona el envío a otras ciudades?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        Una vez confirmado tu pago, procesamos el envío en menos
                                        de 24 horas hábiles. Te enviamos la guía de rastreo
                                        inmediatamente para que puedas monitorear tu paquete hasta
                                        que llegue a tus manos.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="cta-section scroll-effect position-relative overflow-hidden">
            <div class="cta-bg-circle circle-1"></div>
            <div class="cta-bg-circle circle-2"></div>

            <div class="container position-relative z-1">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-10">
                        <h2 class="cta-title mb-3">¿Listo para estrenar tecnología?</h2>
                        <p class="cta-subtitle mb-5">
                            No dejes pasar la oportunidad de tener el smartphone que deseas.
                            Recibe asesoría personalizada de nuestros expertos ahora mismo.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                            <a href="https://wa.me/584121669727" class="btn-cta-primary">
                                <i class="bi bi-whatsapp me-2"></i> Asesoría por WhatsApp
                            </a>
                            <a href="https://wa.me/c/584121669727" class="btn-cta-outline">
                                <i class="bi bi-journal-text me-2"></i> Ver Catálogo Completo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="contact-section-pro scroll-effect reveal-element" id="contact">
            <div class="container">
                <div class="contact-wrapper shadow-lg">
                    <div class="row g-0">
                        <div class="col-lg-5 contact-info-box d-flex flex-column justify-content-between p-5">
                            <div>
                                <h3 class="text-white fw-bold mb-4">Contáctanos</h3>
                                <p class="text-white-50 mb-5">
                                    Estamos aquí para resolver tus dudas. Escríbenos y un asesor
                                    de ADRICELL te responderá a la brevedad.
                                </p>

                                <div class="contact-item d-flex align-items-center mb-4">
                                    <div class="icon-circle bg-white text-primary me-3">
                                        <i class="bi bi-geo-alt-fill" style="color: var(--color-secundario)"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="mb-0 fw-bold">Ubicación</h6>
                                        <small>Barquisimeto, Venezuela</small>
                                    </div>
                                </div>

                                <div class="contact-item d-flex align-items-center mb-4">
                                    <div class="icon-circle bg-white text-primary me-3">
                                        <i class="bi bi-envelope-fill" style="color: var(--color-secundario)"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="mb-0 fw-bold">Correo</h6>
                                        <small>ventas@adrice.com</small>
                                    </div>
                                </div>

                                <div class="contact-item d-flex align-items-center mb-4">
                                    <div class="icon-circle bg-white text-primary me-3">
                                        <i class="bi bi-telephone-fill" style="color: var(--color-secundario)"></i>
                                    </div>
                                    <div class="text-white">
                                        <h6 class="mb-0 fw-bold">Teléfono</h6>
                                        <small>+58 (412) 000-0000</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <h6 class="text-white mb-3">Síguenos en redes:</h6>
                                <div class="social-links-pro">
                                    <a href="#"><i class="bi bi-facebook"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                    <a href="#"><i class="bi bi-tiktok"></i></a>
                                </div>
                            </div>

                            <div class="circle-decoration"></div>
                        </div>

                        <div class="col-lg-7 bg-white p-5">
                            <h3 class="fw-bold mb-4" style="color: var(--color-secundario)">
                                Envíanos un mensaje
                            </h3>
                            <form id="contactFormPro">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="nombre" placeholder="Nombre"
                                                required />
                                            <label for="nombre">Nombre Completo</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control" id="telefono" placeholder="Teléfono"
                                                required />
                                            <label for="telefono">Teléfono</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" placeholder="Email"
                                                required />
                                            <label for="email">Correo Electrónico</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" placeholder="Mensaje" id="mensaje"
                                                style="height: 150px" required></textarea>
                                            <label for="mensaje">¿En qué podemos ayudarte?</label>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn-submit-pro w-100 py-3">
                                            Enviar Mensaje <i class="bi bi-send-fill ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php
    include_once("./layout/footer_Main.php");
    ?>