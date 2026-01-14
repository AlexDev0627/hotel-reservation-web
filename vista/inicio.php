<?php
require_once __DIR__ . '/../controlador/HabitacionesControlador.php';
$habitaciones_controlador = new HabitacionesControlador();
$habitaciones_destacadas = $habitaciones_controlador->leerHabitacionesConLimite(3);
?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Bienvenido a Villa Escondida</h1>
        <p>Experimente el lujo y la comodidad en nuestro exclusivo hotel 5 estrellas.</p>
        <a href="index.php?vista=habitaciones" class="btn btn-primary btn-lg">Ver Habitaciones</a>
    </div>
</div>

<div class="container mt-5 section-spacing">
    <h2 class="section-title">Galería de Fotos</h2>
    <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="img/imagen1.jpg" class="card-img-top" alt="Entrada de la Posada">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="img/imagen3.jpg" class="card-img-top" alt="Vista de la piscina">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="img/habitaciones/imagen2.jpg" class="card-img-top" alt="Habitación Estándar">
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="img/habitaciones/6864a16f7c96b.jpg" class="card-img-top" alt="Habitación Deluxe">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="img/habitaciones/6864a3bd9b757.jpg" class="card-img-top" alt="Suite Presidencial">
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="img/habitaciones/6864a3f75a445.jpg" class="card-img-top" alt="Baño de la Suite">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<div class="container mt-5 section-spacing">
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="img/tomandocafe.jpg" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
            <h2 class="section-title text-start">Sobre Nosotros</h2>
            <p>En Villa Escondida, no solo ofrecemos un lugar para quedarse, sino una experiencia para recordar. Nacimos de un sueño familiar por crear un refugio de paz y confort, donde cada huésped se sienta como en casa, pero con las comodidades de un hotel de lujo.</p>
            <p>Nuestra arquitectura combina el encanto rústico con un diseño moderno, creando un ambiente único y acogedor. Estamos comprometidos con la excelencia en el servicio y la atención al detalle.</p>
        </div>
    </div>
</div>

<div class="container mt-5 section-spacing">
    <h2 class="section-title">Habitaciones Destacadas</h2>
    <div class="row">
        <?php while ($row = $habitaciones_destacadas->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo htmlspecialchars($row['foto']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['tipo']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['tipo']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                    </div>
                    <div class="card-footer">
                        <span class="fw-bold fs-5">$<?php echo htmlspecialchars($row['precio']); ?></span>
                        <a href="index.php?vista=habitaciones" class="btn btn-primary float-end">Ver Detalles</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="container mt-5 section-spacing">
    <h2 class="section-title">Nuestra Ubicación</h2>
    <div class="map-responsive">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3924.737739731104!2d-68.0083886852027!3d10.2279249926204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e805df6a5b5c6c3%3A0x4f9b8f5f6d4e7d4!2sLas%20Morochas%2C%20San%20Diego%2C%20Carabobo%2C%20Venezuela!5e0!3m2!1ses!2ses!4v1625243149629!5m2!1ses!2ses" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>

<div class="container mt-5 section-spacing">
    <h2 class="section-title">Nuestros Servicios</h2>
    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <div class="card p-4">
                <i class="bi bi-wifi display-4 text-primary"></i>
                <h5 class="card-title mt-3">Wi-Fi de Alta Velocidad</h5>
                <p class="card-text">Manténgase conectado con nuestra red de internet de fibra óptica.</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card p-4">
                <i class="bi bi-cup-hot display-4 text-primary"></i>
                <h5 class="card-title mt-3">Desayuno Gourmet</h5>
                <p class="card-text">Disfrute de un desayuno exquisito preparado por nuestros chefs.</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card p-4">
                <i class="bi bi-car display-4 text-primary"></i>
                <h5 class="card-title mt-3">Estacionamiento Gratuito</h5>
                <p class="card-text">Amplio estacionamiento seguro para su comodidad.</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card p-4">
                <i class="bi bi-person-arms-up display-4 text-primary"></i>
                <h5 class="card-title mt-3">Gimnasio</h5>
                <p class="card-text">Mantenga su rutina de ejercicios en nuestro moderno gimnasio.</p>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 section-spacing">
    <h2 class="section-title">Testimonios</h2>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <p class="card-text">"Una experiencia inolvidable. El servicio fue impecable y las instalaciones de primera. ¡Volveremos!"</p>
                    <footer class="blockquote-footer">Ana Pérez</footer>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <p class="card-text">"El mejor hotel en el que me he alojado. La atención al detalle es impresionante. Lo recomiendo totalmente."</p>
                    <footer class="blockquote-footer">Carlos Gómez</footer>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="cta-section text-center p-5">
        <h2>¿Listo para una experiencia inolvidable?</h2>
        <p>Reserve su habitación hoy y déjese consentir por nuestro equipo.</p>
        <a href="index.php?vista=habitaciones" class="btn btn-primary btn-lg">Reservar Ahora</a>
    </div>
</div>