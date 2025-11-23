<!--autor: Barrera Cruz Lypsahaya Amellali-->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión Veterinaria Supreme Vet Care</title>
  <link rel="stylesheet" href="css/estilos_index.css">
  <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
  <style>
    /* Estilos adicionales para las nuevas secciones */
    .seccion {
      padding: 60px 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .titulo-seccion {
      text-align: center;
      margin-bottom: 40px;
    }

    .titulo-seccion h2 {
      font-size: 2.5rem;
      color: #2c3e50;
      margin-bottom: 15px;
    }

    .titulo-seccion p {
      font-size: 1.2rem;
      color: #7f8c8d;
    }

    /* Servicios */
    .servicios-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .servicio-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid #e1e5ee;
    }

    .servicio-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .servicio-icono {
      font-size: 3rem;
      color: #3498db;
      margin-bottom: 20px;
    }

    .servicio-card h3 {
      color: #2c3e50;
      margin-bottom: 15px;
      font-size: 1.5rem;
    }

    .servicio-card p {
      color: #7f8c8d;
      line-height: 1.6;
    }

    /* Productos destacados */
    .productos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-top: 40px;
    }

    .producto-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .producto-card:hover {
      transform: translateY(-5px);
    }

    .producto-imagen {
      width: 100%;
      height: 200px;
      background: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: #3498db;
    }

    .producto-info {
      padding: 20px;
    }

    .producto-info h3 {
      color: #2c3e50;
      margin-bottom: 10px;
    }

    .producto-precio {
      font-size: 1.3rem;
      color: #e74c3c;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .producto-descripcion {
      color: #7f8c8d;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .btn-comprar {
      background: #27ae60;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .btn-comprar:hover {
      background: #219a52;
    }

    /* Por qué elegirnos */
    .razones-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .razon-card {
      text-align: center;
      padding: 30px 20px;
    }

    .razon-icono {
      font-size: 2.5rem;
      color: #9b59b6;
      margin-bottom: 20px;
    }

    .razon-card h3 {
      color: #2c3e50;
      margin-bottom: 15px;
    }

    .razon-card p {
      color: #7f8c8d;
      line-height: 1.6;
    }

    /* Testimonios */
    .testimonios-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .testimonio-card {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      border-left: 5px solid #3498db;
    }

    .testimonio-texto {
      font-style: italic;
      color: #555;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    .testimonio-autor {
      display: flex;
      align-items: center;
    }

    .testimonio-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: #3498db;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      margin-right: 15px;
    }

    .testimonio-info h4 {
      color: #2c3e50;
      margin-bottom: 5px;
    }

    .testimonio-info p {
      color: #7f8c8d;
      font-size: 0.9rem;
    }

    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #3498db, #2c3e50);
      color: white;
      text-align: center;
      padding: 80px 20px;
      border-radius: 15px;
    }

    .cta-section h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .cta-section p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      opacity: 0.9;
    }

    .btn-cta {
      background: #e74c3c;
      color: white;
      border: none;
      padding: 15px 30px;
      font-size: 1.1rem;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-cta:hover {
      background: #c0392b;
    }

    /* Banner mejorado */
    .banner-container {
      position: relative;
      margin-bottom: 0;
    }

    .banner-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.4);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
    }

    .banner-content h2 {
      font-size: 3rem;
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    .banner-content p {
      font-size: 1.3rem;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }

    .btn-banner {
      background: #e74c3c;
      color: white;
      border: none;
      padding: 15px 30px;
      font-size: 1.1rem;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-banner:hover {
      background: #c0392b;
    }

    /* Ofertas especiales */
    .ofertas-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-top: 40px;
    }

    .oferta-card {
      background: linear-gradient(135deg, #ff6b6b, #ee5a24);
      color: white;
      padding: 30px;
      border-radius: 15px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .oferta-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: rgba(255,255,255,0.1);
      transform: rotate(45deg);
    }

    .oferta-badge {
      background: #2c3e50;
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.8rem;
      position: absolute;
      top: 15px;
      right: 15px;
    }

    .oferta-card h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      position: relative;
    }

    .oferta-card .precio-original {
      text-decoration: line-through;
      opacity: 0.7;
      margin-right: 10px;
    }

    .oferta-card .precio-oferta {
      font-size: 1.8rem;
      font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .seccion {
        padding: 40px 15px;
      }

      .titulo-seccion h2 {
        font-size: 2rem;
      }

      .banner-content h2 {
        font-size: 2rem;
      }

      .banner-content p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <!-- ENCABEZADO -->
  <header class="encabezado">
    <div class="contenedor-logo">
      <img src="imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
      <h1>VetCare</h1>
    </div>
  </header>

  <!-- BARRA DE NAVEGACIÓN -->
  <nav class="barra-navegacion">
    <ul>
      <li><a href="index.php"><i class="fa-solid fa-house"></i> Inicio</a></li>
      <li><a href="#mas-vendidos"><i class="fa-solid fa-star"></i> Los más vendidos</a></li>
      <li><a href="#ofertas"><i class="fa-solid fa-dollar-sign"></i> Ofertas</a></li>
      <li><a href="#servicios"><i class="fa-solid fa-stethoscope"></i> Servicios</a></li>
      <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Iniciar sesión</a></li>
    </ul>
  </nav>

  <!-- BANNER PRINCIPAL -->
  <section class="banner-container">
    <img src="imagenes/banner.png" alt="Banner principal" class="banner">
    <div class="banner-overlay">
      <div class="banner-content">
        <h2>Cuidamos de tu mejor amigo</h2>
        <p>Servicios veterinarios de calidad con amor y profesionalismo</p>
        <a href="#servicios" class="btn-banner">Conocer Servicios</a>
      </div>
    </div>
  </section>

  <!-- SERVICIOS -->
  <section id="servicios" class="seccion">
    <div class="titulo-seccion">
      <h2>Nuestros Servicios Veterinarios</h2>
      <p>Ofrecemos atención completa para la salud y bienestar de tu mascota</p>
    </div>
    <div class="servicios-grid">
      <div class="servicio-card">
        <div class="servicio-icono">
          <i class="fas fa-syringe"></i>
        </div>
        <h3>Vacunación</h3>
        <p>Programa completo de vacunación para proteger a tu mascota de enfermedades comunes y peligrosas.</p>
      </div>
      
      <div class="servicio-card">
        <div class="servicio-icono">
          <i class="fas fa-stethoscope"></i>
        </div>
        <h3>Consulta General</h3>
        <p>Evaluación médica completa y diagnóstico profesional para el cuidado de la salud de tu mascota.</p>
      </div>
      
      <div class="servicio-card">
        <div class="servicio-icono">
          <i class="fas fa-cut"></i>
        </div>
        <h3>Estética Canina</h3>
        <p>Servicios de baño, corte de pelo y uñas para mantener a tu mascota limpia y saludable.</p>
      </div>
      
      <div class="servicio-card">
        <div class="servicio-icono">
          <i class="fas fa-heartbeat"></i>
        </div>
        <h3>Urgencias 24/7</h3>
        <p>Atención médica inmediata para emergencias y situaciones críticas en cualquier momento.</p>
      </div>
      
      <div class="servicio-card">
        <div class="servicio-icono">
          <i class="fas fa-x-ray"></i>
        </div>
        <h3>Radiografías</h3>
        <p>Estudios de imagen diagnóstico para identificar problemas óseos y de órganos internos.</p>
      </div>
      
      <div class="servicio-card">
        <div class="servicio-icono">
          <i class="fas fa-teeth"></i>
        </div>
        <h3>Limpieza Dental</h3>
        <p>Cuidado dental profesional para prevenir enfermedades y mantener una boca saludable.</p>
      </div>
    </div>
  </section>

  <!-- PRODUCTOS DESTACADOS -->
  <section id="mas-vendidos" class="seccion" style="background: #f8f9fa;">
    <div class="titulo-seccion">
      <h2>Productos Más Vendidos</h2>
      <p>Lo que más eligen los dueños de mascotas responsables</p>
    </div>
    <div class="productos-grid">
      <div class="producto-card">
        <div class="producto-imagen">
          <i class="fas fa-bone"></i>
        </div>
        <div class="producto-info">
          <h3>Alimento Premium Adultos</h3>
          <div class="producto-precio">$450.00</div>
          <p class="producto-descripcion">Alimento balanceado para perros adultos de razas medianas y grandes</p>
          <button class="btn-comprar">Agregar al Carrito</button>
        </div>
      </div>
      
      <div class="producto-card">
        <div class="producto-imagen">
          <i class="fas fa-cat"></i>
        </div>
        <div class="producto-info">
          <h3>Alimento Gatos Castrados</h3>
          <div class="producto-precio">$380.00</div>
          <p class="producto-descripcion">Alimento especial para gatos esterilizados, control de peso</p>
          <button class="btn-comprar">Agregar al Carrito</button>
        </div>
      </div>
      
      <div class="producto-card">
        <div class="producto-imagen">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div class="producto-info">
          <h3>Antiparasitario Interno</h3>
          <div class="producto-precio">$150.00</div>
          <p class="producto-descripcion">Tabletas para desparasitación interna mensual</p>
          <button class="btn-comprar">Agregar al Carrito</button>
        </div>
      </div>
      
      <div class="producto-card">
        <div class="producto-imagen">
          <i class="fas fa-paw"></i>
        </div>
        <div class="producto-info">
          <h3>Shampoo Antiparasitario</h3>
          <div class="producto-precio">$120.00</div>
          <p class="producto-descripcion">Shampoo para eliminar pulgas y garrapatas</p>
          <button class="btn-comprar">Agregar al Carrito</button>
        </div>
      </div>
    </div>
  </section>

  <!-- OFERTAS ESPECIALES -->
  <section id="ofertas" class="seccion">
    <div class="titulo-seccion">
      <h2>Ofertas Especiales</h2>
      <p>Aprovecha nuestros descuentos exclusivos</p>
    </div>
    <div class="ofertas-grid">
      <div class="oferta-card">
        <div class="oferta-badge">-20%</div>
        <h3>Paquete Vacunación Completo</h3>
        <p>Incluye todas las vacunas del primer año</p>
        <div class="precios">
          <span class="precio-original">$800.00</span>
          <span class="precio-oferta">$640.00</span>
        </div>
      </div>
      
      <div class="oferta-card">
        <div class="oferta-badge">-15%</div>
        <h3>Estética + Desparasitación</h3>
        <p>Baño, corte y desparasitación interna</p>
        <div class="precios">
          <span class="precio-original">$530.00</span>
          <span class="precio-oferta">$450.50</span>
        </div>
      </div>
      
      <div class="oferta-card">
        <div class="oferta-badge">-25%</div>
        <h3>Kit Cachorro</h3>
        <p>Primera consulta + vacuna + alimento</p>
        <div class="precios">
          <span class="precio-original">$950.00</span>
          <span class="precio-oferta">$712.50</span>
        </div>
      </div>
    </div>
  </section>

  <!-- POR QUÉ ELEGIRNOS -->
  <section class="seccion" style="background: #f8f9fa;">
    <div class="titulo-seccion">
      <h2>¿Por Qué Elegir Supreme VetCare?</h2>
      <p>Las razones que nos hacen diferentes</p>
    </div>
    <div class="razones-grid">
      <div class="razon-card">
        <div class="razon-icono">
          <i class="fas fa-user-md"></i>
        </div>
        <h3>Veterinarios Certificados</h3>
        <p>Contamos con profesionales altamente capacitados y en constante actualización.</p>
      </div>
      
      <div class="razon-card">
        <div class="razon-icono">
          <i class="fas fa-clock"></i>
        </div>
        <h3>Horario Extendido</h3>
        <p>Atención de lunes a sabado con servicio de urgencias 24 horas.</p>
      </div>
      
      <div class="razon-card">
        <div class="razon-icono">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Equipo Moderno</h3>
        <p>Tecnología de última generación para diagnósticos precisos y tratamientos efectivos.</p>
      </div>
      
      <div class="razon-card">
        <div class="razon-icono">
          <i class="fas fa-heart"></i>
        </div>
        <h3>Amor por los Animales</h3>
        <p>Tratamos a cada mascota con el cariño y respeto que se merece.</p>
      </div>
    </div>
  </section>

  <!-- TESTIMONIOS -->
  <section class="seccion">
    <div class="titulo-seccion">
      <h2>Lo Que Dicen Nuestros Clientes</h2>
      <p>Experiencias reales de dueños de mascotas felices</p>
    </div>
    <div class="testimonios-grid">
      <div class="testimonio-card">
        <div class="testimonio-texto">
          "Excelente servicio! Salvaron la vida de mi perro cuando tuvo una emergencia. Los veterinarios son muy profesionales y el trato es excepcional."
        </div>
        <div class="testimonio-autor">
          <div class="testimonio-avatar">MC</div>
          <div class="testimonio-info">
            <h4>María González</h4>
            <p>Dueña de Max (Golden Retriever)</p>
          </div>
        </div>
      </div>
      
      <div class="testimonio-card">
        <div class="testimonio-texto">
          "Llevo a mis 3 gatos aquí desde hace años. Siempre reciben la mejor atención y los precios son justos. ¡Totalmente recomendados!"
        </div>
        <div class="testimonio-autor">
          <div class="testimonio-avatar">CR</div>
          <div class="testimonio-info">
            <h4>Carlos Rodríguez</h4>
            <p>Dueño de 3 gatos siameses</p>
          </div>
        </div>
      </div>
      
      <div class="testimonio-card">
        <div class="testimonio-texto">
          "El servicio de estética es fantástico. Mi perro siempre sale feliz y hermoso. Además, los productos que venden son de primera calidad."
        </div>
        <div class="testimonio-autor">
          <div class="testimonio-avatar">AL</div>
          <div class="testimonio-info">
            <h4>Ana López</h4>
            <p>Dueña de Luna (Poodle)</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PIE DE PÁGINA -->
  <?php require "footer.php"; ?>

  <script>
    // Smooth scroll para los enlaces de navegación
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

    // Efecto de contador para estadísticas (puedes agregar esto si quieres)
    function iniciarContadores() {
      const contadores = document.querySelectorAll('.contador');
      contadores.forEach(contador => {
        const objetivo = +contador.getAttribute('data-objetivo');
        const incremento = objetivo / 200;
        let actual = 0;
        
        const timer = setInterval(() => {
          actual += incremento;
          if (actual >= objetivo) {
            contador.textContent = objetivo + '+';
            clearInterval(timer);
          } else {
            contador.textContent = Math.ceil(actual) + '+';
          }
        }, 10);
      });
    }

    // Iniciar contadores cuando la sección sea visible
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          iniciarContadores();
        }
      });
    });

    // Observar la sección de estadísticas si la agregas
    // observer.observe(document.getElementById('estadisticas'));
  </script>
</body>
</html>