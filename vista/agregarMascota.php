<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión Veterinaria Supreme Vet Care</title>
  <link rel="stylesheet" href="css/formNvoCte.css">
  <link rel="stylesheet" href="css/estilos_index.css">
  <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
  <style>
    .grupo-formulario select {
      width: 100%;
      padding: 12px;
      border: 2px solid #3674B5;
      border-radius: 5px;
      font-size: 16px;
      background: white;
      transition: all 0.3s ease;
    }
    
    .grupo-formulario select:focus {
      border-color: #2a5d94;
      box-shadow: 0 0 5px rgba(42, 93, 148, 0.3);
      outline: none;
    }
    
    .info-cliente {
      background: #f0f8ff;
      padding: 10px;
      border-radius: 5px;
      margin: 5px 0;
      border-left: 3px solid #3674B5;
      font-size: 14px;
    }
    
    .cargando {
      color: #666;
      font-style: italic;
    }
    
    .error-carga {
      color: #dc3545;
      font-style: italic;
    }
    
    .edad-calculada {
      background: #e7f3ff;
      padding: 8px;
      border-radius: 4px;
      margin: 5px 0;
      font-weight: bold;
      color: #0b3d91;
    }
  </style>
</head>
<body>
  <!-- ENCABEZADO -->
  <header class="encabezado">
    <div class="contenedor-logo">
      <img src="imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
      <h1>Gestión Veterinaria</h1>
    </div>
  </header>

  <!-- BARRA DE NAVEGACIÓN -->
  <nav class="barra-navegacion">
    <ul>
      <li><a href="perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
      <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="contenedor">
    <h2>Ingresa datos de la Mascota</h2>
    <form method="post" action="../control/agregarMas.php" class="formulario-columnas" onsubmit="return validarFormulario()">
      <!-- CONTENEDOR DE LAS DOS COLUMNAS -->
      <div class="contenedor-columnas">
        <!-- COLUMNA IZQUIERDA -->
        <div class="columna-izquierda">
          <div class="grupo-formulario">
            <label for="nombre">Nombre de la Mascota:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej: Max, Luna, Toby" required>
          </div>
          
          <div class="grupo-formulario">
            <label for="id_cliente">Propietario (Cliente):</label>
            <select id="id_cliente" name="id_cliente" required onchange="mostrarInfoCliente()">
              <option value="">Seleccione un cliente</option>
              <?php
              // Conexión para cargar clientes
              $server = "localhost";
              $user = "root";
              $pass = "";
              $db = "vetcare";
              
              $conexion = new mysqli($server, $user, $pass, $db);
              
              if ($conexion->connect_error) {
                  echo '<option value="" class="error-carga">Error al conectar con la base de datos</option>';
              } else {
                  $sql = "SELECT id_cliente, nombre, apellido_Pat, apellido_Mat, correo, whatsapp 
                          FROM clientes 
                          ORDER BY apellido_Pat, apellido_Mat, nombre";
                  $resultado = $conexion->query($sql);
                  
                  if ($resultado && $resultado->num_rows > 0) {
                      while ($cliente = $resultado->fetch_assoc()) {
                          $nombre_completo = $cliente['nombre'] . ' ' . $cliente['apellido_Pat'] . ' ' . $cliente['apellido_Mat'];
                          $id_cliente = htmlspecialchars($cliente['id_cliente']);
                          $nombre_completo_esc = htmlspecialchars($nombre_completo);
                          $correo_esc = htmlspecialchars($cliente['correo']);
                          $whatsapp_esc = htmlspecialchars($cliente['whatsapp']);
                          
                          echo "<option value='{$id_cliente}' 
                                  data-correo='{$correo_esc}' 
                                  data-whatsapp='{$whatsapp_esc}'
                                  data-nombre='{$nombre_completo_esc}'>
                                  {$id_cliente} - {$nombre_completo_esc}
                                </option>";
                      }
                  } else {
                      echo '<option value="" class="cargando">No hay clientes registrados</option>';
                  }
                  $conexion->close();
              }
              ?>
            </select>
            <div id="info-cliente" class="info-cliente" style="display: none;">
              <strong>Información del cliente seleccionado:</strong>
              <div><strong>Nombre:</strong> <span id="cliente-nombre-texto"></span></div>
              <div><strong>Correo:</strong> <span id="cliente-correo-texto"></span></div>
              <div><strong>WhatsApp:</strong> <span id="cliente-whatsapp-texto"></span></div>
            </div>
          </div>
          
          <div class="grupo-formulario">
            <label for="especie">Especie:</label>
            <select id="especie" name="especie" required onchange="cargarRazas()">
              <option value="">Seleccione una especie</option>
              <option value="Perro">Perro</option>
              <option value="Gato">Gato</option>
              <option value="Ave">Ave</option>
              <option value="Roedor">Roedor</option>
              <option value="Reptil">Reptil</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
          
          <div class="grupo-formulario">
            <label for="raza">Raza:</label>
            <select id="raza" name="raza" required>
              <option value="">Primero seleccione una especie</option>
            </select>
          </div>
        </div>
        
        <!-- COLUMNA DERECHA -->
        <div class="columna-derecha">
          <div class="grupo-formulario">
            <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required onchange="calcularEdad()">
            <div id="edad-calculada" class="edad-calculada" style="display: none;">
              Edad aproximada: <span id="edad-texto"></span>
            </div>
          </div>
          
          <div class="grupo-formulario">
            <label for="peso">Peso (kg):</label>
            <input type="number" id="peso" name="peso" step="0.1" min="0.1" max="100" placeholder="0.0" required>
          </div>
          
          <!-- Espacio reservado para futuros campos -->
          <div class="grupo-formulario">
            <!-- Puedes agregar más campos aquí en el futuro -->
          </div>
        </div>
      </div>
      
      <!-- BOTONES ABAJO DE LAS COLUMNAS -->
      <div class="contenedor-botones">
        <input type="submit" name="registro" value="Registrar Mascota" class="btn btn-registrar">
        <a href="consultarMas.php" class="btn btn-cancelar">Cancelar</a>
      </div>
    </form>
  </div>

  <script>
    // Razas por especie
    const razasPorEspecie = {
      'Perro': [
        'Labrador Retriever', 'Pastor Alemán', 'Bulldog Francés', 'Golden Retriever',
        'Chihuahua', 'Poodle', 'Bulldog Inglés', 'Beagle', 'Rottweiler', 'Yorkshire Terrier',
        'Boxer', 'Dálmata', 'Husky Siberiano', 'Doberman', 'Gran Danés', 'San Bernardo',
        'Shih Tzu', 'Pug', 'Mestizo', 'Otra raza'
      ],
      'Gato': [
        'Siamés', 'Persa', 'Maine Coon', 'Bengalí', 'Esfinge', 'Angora Turco',
        'British Shorthair', 'Scottish Fold', 'Ragdoll', 'Siberiano',
        'Azul Ruso', 'Birmano', 'Abisinio', 'Mestizo', 'Otra raza'
      ],
      'Ave': [
        'Perico Australiano', 'Cacatúa', 'Guacamaya', 'Loro Africano Gris',
        'Canario', 'Diamante Mandarín', 'Agapornis', 'Ninfa',
        'Jilguero', 'Cotorra', 'Otra especie'
      ],
      'Roedor': [
        'Hámster', 'Cobaya', 'Ratón Doméstico', 'Rata Doméstica',
        'Chinchilla', 'Jerbo', 'Degú', 'Otra especie'
      ],
      'Reptil': [
        'Iguana', 'Gecko Leopardo', 'Tortuga de Tierra', 'Tortuga de Agua',
        'Serpiente de Maíz', 'Dragón Barbudo', 'Camaleón', 'Otra especie'
      ],
      'Otro': [
        'Conejo', 'Erizo', 'Hurón', 'Pez', 'Tortuga', 'Otro'
      ]
    };

    function cargarRazas() {
      const especieSelect = document.getElementById('especie');
      const razaSelect = document.getElementById('raza');
      const especie = especieSelect.value;
      
      razaSelect.innerHTML = '<option value="">Seleccione una raza</option>';
      
      if (especie && razasPorEspecie[especie]) {
        razasPorEspecie[especie].forEach(raza => {
          const option = document.createElement('option');
          option.value = raza;
          option.textContent = raza;
          razaSelect.appendChild(option);
        });
      }
    }

    function calcularEdad() {
      const fechaNacimiento = document.getElementById('fecha_nacimiento').value;
      const edadDiv = document.getElementById('edad-calculada');
      const edadTexto = document.getElementById('edad-texto');
      
      if (fechaNacimiento) {
        const nacimiento = new Date(fechaNacimiento);
        const hoy = new Date();
        
        let años = hoy.getFullYear() - nacimiento.getFullYear();
        let meses = hoy.getMonth() - nacimiento.getMonth();
        
        if (meses < 0) {
          años--;
          meses += 12;
        }
        
        let textoEdad = '';
        if (años > 0) {
          textoEdad += `${años} año${años !== 1 ? 's' : ''}`;
          if (meses > 0) {
            textoEdad += ` y ${meses} mes${meses !== 1 ? 'es' : ''}`;
          }
        } else {
          textoEdad = `${meses} mes${meses !== 1 ? 'es' : ''}`;
        }
        
        edadTexto.textContent = textoEdad;
        edadDiv.style.display = 'block';
      } else {
        edadDiv.style.display = 'none';
      }
    }

    function mostrarInfoCliente() {
      const select = document.getElementById('id_cliente');
      const infoDiv = document.getElementById('info-cliente');
      const nombreTexto = document.getElementById('cliente-nombre-texto');
      const correoTexto = document.getElementById('cliente-correo-texto');
      const whatsappTexto = document.getElementById('cliente-whatsapp-texto');
      
      if (select.value) {
        const selectedOption = select.options[select.selectedIndex];
        const nombre = selectedOption.getAttribute('data-nombre');
        const correo = selectedOption.getAttribute('data-correo');
        const whatsapp = selectedOption.getAttribute('data-whatsapp');
        
        nombreTexto.textContent = nombre;
        correoTexto.textContent = correo;
        whatsappTexto.textContent = whatsapp;
        infoDiv.style.display = 'block';
      } else {
        infoDiv.style.display = 'none';
      }
    }
    
    function validarFormulario() {
      const nombre = document.getElementById('nombre').value;
      const idCliente = document.getElementById('id_cliente').value;
      const especie = document.getElementById('especie').value;
      const raza = document.getElementById('raza').value;
      const fechaNacimiento = document.getElementById('fecha_nacimiento').value;
      const peso = parseFloat(document.getElementById('peso').value);
      
      // Validar campos obligatorios
      if (!nombre.trim()) {
        alert('El nombre de la mascota es obligatorio');
        return false;
      }
      
      if (!idCliente) {
        alert('Debe seleccionar un propietario');
        return false;
      }
      
      if (!especie) {
        alert('Debe seleccionar una especie');
        return false;
      }
      
      if (!raza) {
        alert('Debe seleccionar una raza');
        return false;
      }
      
      if (!fechaNacimiento) {
        alert('La fecha de nacimiento es obligatoria');
        return false;
      }
      
      // Validar que la fecha no sea futura
      const fechaNac = new Date(fechaNacimiento);
      const hoy = new Date();
      if (fechaNac > hoy) {
        alert('La fecha de nacimiento no puede ser futura');
        return false;
      }
      
      // Validar que la fecha no sea muy antigua (más de 50 años)
      const anioNacimiento = fechaNac.getFullYear();
      const anioActual = hoy.getFullYear();
      if (anioNacimiento < (anioActual - 50)) {
        alert('La fecha de nacimiento no puede ser mayor a 50 años');
        return false;
      }
      
      // Validar peso
      if (peso <= 0) {
        alert('El peso debe ser mayor a 0');
        return false;
      }
      
      return true;
    }

    // Validación en tiempo real para el campo de peso
    document.getElementById('peso').addEventListener('input', function(e) {
      const valor = parseFloat(this.value);
      if (valor <= 0) {
        this.style.borderColor = '#dc3545';
      } else {
        this.style.borderColor = '#3674B5';
      }
    });

    // Asegurar que la fecha máxima sea hoy
    document.addEventListener('DOMContentLoaded', function() {
      const fechaInput = document.getElementById('fecha_nacimiento');
      const hoy = new Date().toISOString().split('T')[0];
      fechaInput.max = hoy;
    });
  </script>

  <!-- PIE DE PÁGINA -->
    <footer>
    <table class="tabla-pie">
      <tr>
        <td class="columna-contacto">
          <center>
            <p>VetCare <i class="far fa-copyright"></i>2025 . Team Nova</p>
            <p>
              <strong><i class="fas fa-map-marker-alt"></i></strong>
              C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
            </p>
            <i class="fas fa-phone"></i> 55 8226 0659<br>    
          </center>
        </td>
      </tr>
    </table>
  </footer>
</body>
</html>