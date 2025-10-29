<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareCenter Nutrición - Tu Salud en Buenas Manos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .logo span {
            color: #ffd700;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #ffd700;
        }

        .btn {
            background: #ff6b6b;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #ff5252;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 150px 20px 100px;
            text-align: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #ffd700;
            color: #333;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid white;
        }

        /* Features Section */
        .features {
            padding: 80px 20px;
            background: #f8f9fa;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 15px;
        }

        .section-title p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Services Section */
        .services {
            padding: 80px 20px;
            background: white;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .service-card .price {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 20px 0;
        }

        .service-features {
            list-style: none;
            margin: 20px 0;
        }

        .service-features li {
            margin: 10px 0;
            padding: 5px 0;
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .cta p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        .footer {
            background: #333;
            color: white;
            padding: 50px 20px 20px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h3 {
            margin-bottom: 20px;
            color: #ffd700;
        }

        .footer-section p, .footer-section a {
            color: #ccc;
            line-height: 1.6;
            text-decoration: none;
        }

        .footer-section a:hover {
            color: #ffd700;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #555;
            color: #ccc;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 200px;
                text-align: center;
            }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            position: relative;
        }

        .close {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .modal-buttons .btn {
            flex: 1;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">Care<span>Center</span></div>
            <div class="nav-links">
                <a href="#inicio">Inicio</a>
                <a href="#servicios">Servicios</a>
                <a href="#nosotros">Nosotros</a>
                <a href="#contacto">Contacto</a>
                <a href="/login" class="btn">Iniciar Sesión</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="hero-content">
            <h1>Transforma Tu Salud con CareCenter</h1>
            <p>Planificación nutricional personalizada, seguimiento profesional y resultados que perduran. Tu camino hacia una vida más saludable comienza aquí.</p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary" onclick="openModal()">Programar Mi Primera Cita</a>
                <a href="#servicios" class="btn btn-secondary">Conocer Servicios</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="section-title">
            <h2>¿Por Qué Elegir CareCenter?</h2>
            <p>Ofrecemos un enfoque integral para tu bienestar nutricional</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">👨‍⚕️</div>
                <h3>Nutricionistas Expertos</h3>
                <p>Profesionales certificados con amplia experiencia en planificación nutricional personalizada.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Seguimiento Continuo</h3>
                <p>Monitoreamos tu progreso y ajustamos tu plan según tus resultados y necesidades.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🍎</div>
                <h3>Planes Personalizados</h3>
                <p>Diseñamos planes alimenticios adaptados a tus gustos, horarios y objetivos específicos.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h3>Servicio de Catering</h3>
                <p>Recibe comidas preparadas en tu domicilio según las recomendaciones de tu nutricionista.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="servicios">
        <div class="section-title">
            <h2>Nuestros Servicios</h2>
            <p>Encuentra el plan perfecto para tus objetivos de salud</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <h3>Asesoramiento Básico</h3>
                <div class="price">$150</div>
                <ul class="service-features">
                    <li>✓ Consulta inicial completa</li>
                    <li>✓ Plan alimentario de 15 días</li>
                    <li>✓ 1 evaluación de control</li>
                    <li>✓ Recomendaciones personalizadas</li>
                </ul>
                <a href="#" class="btn btn-primary" onclick="openModal()">Comenzar Ahora</a>
            </div>
            <div class="service-card">
                <h3>Catering 15 Días</h3>
                <div class="price">$300</div>
                <ul class="service-features">
                    <li>✓ Todo del plan básico</li>
                    <li>✓ Comidas preparadas diarias</li>
                    <li>✓ Entrega a domicilio</li>
                    <li>✓ 2 evaluaciones quincenales</li>
                </ul>
                <a href="#" class="btn btn-primary" onclick="openModal()">Elegir Plan</a>
            </div>
            <div class="service-card">
                <h3>Catering 30 Días</h3>
                <div class="price">$550</div>
                <ul class="service-features">
                    <li>✓ Todo del catering 15 días</li>
                    <li>✓ Servicio por 30 días completos</li>
                    <li>✓ Soporte nutricional premium</li>
                    <li>✓ 4 evaluaciones de seguimiento</li>
                </ul>
                <a href="#" class="btn btn-primary" onclick="openModal()">Mejor Opción</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <h2>¿Listo para Cambiar Tu Vida?</h2>
        <p>Más de 1,000 pacientes han transformado su salud con nosotros. Únete a la comunidad CareCenter hoy mismo.</p>
        <a href="#" class="btn btn-primary" onclick="openModal()">Comenzar Mi Transformación</a>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contacto">
        <div class="footer-content">
            <div class="footer-section">
                <h3>CareCenter Nutrición</h3>
                <p>Tu salud es nuestra prioridad. Ofrecemos servicios integrales de nutrición y bienestar.</p>
            </div>
            <div class="footer-section">
                <h3>Contacto</h3>
                <p>📞 (591) 634-789 -02</p>
                <p>✉️ info@carecenter.com</p>
                <p>📍 Av. Principal 123, Santa Cruz</p>
            </div>
            <div class="footer-section">
                <h3>Enlaces Rápidos</h3>
                <p><a href="/login">Iniciar Sesión</a></p>
                <p><a href="/register">Registrarse</a></p>
                <p><a href="#servicios">Servicios</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 CareCenter Nutrición. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Modal para login/registro -->
    <div id="authModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 style="text-align: center; margin-bottom: 20px; color: #333;">¡Un Paso Más!</h2>
            <p style="text-align: center; color: #666; margin-bottom: 30px;">
                Para programar tu cita, necesitas tener una cuenta en CareCenter.
            </p>
            <div class="modal-buttons">
                <a href="/register" class="btn btn-primary">Crear Cuenta</a>
                <a href="/login" class="btn btn-secondary">Ya Tengo Cuenta</a>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('authModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('authModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('authModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Header background on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(102, 126, 234, 0.95)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                header.style.backdropFilter = 'none';
            }
        });
    </script>
</body>
</html>