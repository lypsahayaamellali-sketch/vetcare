<?php
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "vetcare";

// Conexión
$conexion = new mysqli($server, $user, $pass, $db);
if ($conexion->connect_error) {
    die("
        <div style='
            background: #fee;
            border: 2px solid #fcc;
            border-radius: 10px;
            padding: 20px;
            margin: 20px;
            color: #c33;
            text-align: center;
            font-family: Arial, sans-serif;
        '>
            <h3>❌ Error de conexión</h3>
            <p>" . $conexion->connect_error . "</p>
        </div>
    ");
}

// Función para mostrar el encabezado
function mostrarEncabezado() {
    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gestión Veterinaria Supreme Vet Care</title>
        <link rel="stylesheet" href="../vista/css/estilos_index.css">
        <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    </head>
    <body>
    <!-- ENCABEZADO -->
    <header class="encabezado">
        <div class="contenedor-logo">
            <img src="../vista/imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
            <h1>Gestión Veterinaria</h1>
        </div>
    </header>

    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="barra-navegacion">
        <ul>
            <li><a href="../vista/perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="../vista/iniciar_sesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <main class="contenido-principal">';
}

// Función para mostrar el footer
function mostrarFooter() {
    echo '
    </main>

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
    </html>';
}

// Mostrar encabezado
mostrarEncabezado();

if (isset($_POST['registro'])) {

    // Capturar datos del formulario
    $nombre           = trim($_POST['nombre']);
    $id_cliente       = $_POST['id_cliente'];
    $especie          = $_POST['especie'];
    $raza             = $_POST['raza'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $peso             = floatval($_POST['peso']);

    // Validaciones
    if (empty($nombre) || empty($id_cliente) || empty($especie) || empty($raza) || empty($fecha_nacimiento)) {
        echo "
        <div style='
            background: #fee;
            border: 2px solid #fcc;
            border-radius: 10px;
            padding: 25px;
            margin: 20px auto;
            max-width: 500px;
            text-align: center;
            font-family: \"Poppins\", sans-serif;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        '>
            <div style='
                font-size: 48px;
                color: #dc3545;
                margin-bottom: 15px;
            '>❌</div>
            <h3 style='
                color: #c33;
                margin-bottom: 15px;
                font-size: 1.5rem;
            '>Datos incompletos</h3>
            <p style='
                background: white;
                padding: 12px;
                border-radius: 6px;
                border: 1px solid #fcc;
                font-size: 1rem;
                color: #c33;
                margin: 10px 0;
            '>
                Por favor, complete todos los campos obligatorios.
            </p>
            <div style='margin-top: 20px;'>
                <a href='javascript:history.back()' style='
                    background: #6c757d;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                ' onmouseover='this.style.background=\"#5a6268\"' 
                   onmouseout='this.style.background=\"#6c757d\"'>
                    <i class=\"fas fa-arrow-left\"></i> Intentar de nuevo
                </a>
            </div>
        </div>
        ";
        mostrarFooter();
        exit;
    }

    // Validar que la fecha no sea futura
    if (strtotime($fecha_nacimiento) > time()) {
        echo "
        <div style='
            background: #fee;
            border: 2px solid #fcc;
            border-radius: 10px;
            padding: 25px;
            margin: 20px auto;
            max-width: 500px;
            text-align: center;
            font-family: \"Poppins\", sans-serif;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        '>
            <div style='
                font-size: 48px;
                color: #dc3545;
                margin-bottom: 15px;
            '>❌</div>
            <h3 style='
                color: #c33;
                margin-bottom: 15px;
                font-size: 1.5rem;
            '>Fecha inválida</h3>
            <p style='
                background: white;
                padding: 12px;
                border-radius: 6px;
                border: 1px solid #fcc;
                font-size: 1rem;
                color: #c33;
                margin: 10px 0;
            '>
                La fecha de nacimiento no puede ser futura.
            </p>
            <div style='margin-top: 20px;'>
                <a href='javascript:history.back()' style='
                    background: #6c757d;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                ' onmouseover='this.style.background=\"#5a6268\"' 
                   onmouseout='this.style.background=\"#6c757d\"'>
                    <i class=\"fas fa-arrow-left\"></i> Intentar de nuevo
                </a>
            </div>
        </div>
        ";
        mostrarFooter();
        exit;
    }

    // Verificar que el cliente existe y obtener el nombre del propietario
    $verificar_cliente = "SELECT nombre FROM clientes WHERE id_cliente = ?";
    $stmt = $conexion->prepare($verificar_cliente);
    $stmt->bind_param("s", $id_cliente);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows === 0) {
        echo "
        <div style='
            background: #fee;
            border: 2px solid #fcc;
            border-radius: 10px;
            padding: 25px;
            margin: 20px auto;
            max-width: 500px;
            text-align: center;
            font-family: \"Poppins\", sans-serif;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        '>
            <div style='
                font-size: 48px;
                color: #dc3545;
                margin-bottom: 15px;
            '>❌</div>
            <h3 style='
                color: #c33;
                margin-bottom: 15px;
                font-size: 1.5rem;
            '>Cliente no encontrado</h3>
            <p style='
                background: white;
                padding: 12px;
                border-radius: 6px;
                border: 1px solid #fcc;
                font-size: 1rem;
                color: #c33;
                margin: 10px 0;
            '>
                El cliente seleccionado no existe en la base de datos.
            </p>
            <div style='margin-top: 20px;'>
                <a href='javascript:history.back()' style='
                    background: #6c757d;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                ' onmouseover='this.style.background=\"#5a6268\"' 
                   onmouseout='this.style.background=\"#6c757d\"'>
                    <i class=\"fas fa-arrow-left\"></i> Intentar de nuevo
                </a>
            </div>
        </div>
        ";
        mostrarFooter();
        exit;
    }

    // Obtener el nombre del propietario
    $fila_cliente = $resultado->fetch_assoc();
    $propietario = $fila_cliente['nombre'];
    $stmt->close();

    // Generar ID de mascota
    $prefijo = "MASC-25";
    $numero = 1;

    $consultaUltimo = "SELECT id_mascota FROM mascotas ORDER BY id_mascota DESC LIMIT 1";
    $resultado = $conexion->query($consultaUltimo);
    
    if ($resultado && $resultado->num_rows > 0) {
        $ultimoID = $resultado->fetch_assoc()['id_mascota'];
        
        if (preg_match('/^MASC-25(\d{3})$/', $ultimoID, $coincidencia)) {
            $numero = intval($coincidencia[1]) + 1;
        } else {
            $consultaMax = "SELECT MAX(CAST(SUBSTRING(id_mascota, 8) AS UNSIGNED)) as max_num 
                           FROM mascotas 
                           WHERE id_mascota LIKE 'MASC-25%' 
                           AND LENGTH(id_mascota) = 9";
            $resultMax = $conexion->query($consultaMax);
            if ($resultMax && $resultMax->num_rows > 0) {
                $fila = $resultMax->fetch_assoc();
                $numero = ($fila['max_num'] > 0) ? $fila['max_num'] + 1 : 1;
            }
        }
    }

    $id_mascota = $prefijo . str_pad($numero, 3, "0", STR_PAD_LEFT);

    // Insertar mascota - CÓDIGO CORREGIDO
    $sql = "INSERT INTO mascotas 
            (id_mascota, nombre, propietario, raza, peso, id_cliente, especie, fecha_nacimiento)
            VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // "ssssdsss" - 8 parámetros: 
        // s=id_mascota, s=nombre, s=propietario, s=raza, d=peso, s=id_cliente, s=especie, s=fecha_nacimiento
        $stmt->bind_param("ssssdsss", $id_mascota, $nombre, $propietario, $raza, $peso, $id_cliente, $especie, $fecha_nacimiento);
        
        if ($stmt->execute()) {
            echo "
            <div style='
                background: #f0f8ff;
                border: 2px solid #5dade2;
                border-radius: 10px;
                padding: 25px;
                margin: 20px auto;
                max-width: 500px;
                text-align: center;
                font-family: \"Poppins\", sans-serif;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            '>
                <div style='
                    font-size: 48px;
                    color: #28a745;
                    margin-bottom: 15px;
                '>✅</div>
                <h3 style='
                    color: #3674B5;
                    margin-bottom: 15px;
                    font-size: 1.5rem;
                '>Mascota registrada exitosamente</h3>
                <p style='
                    background: white;
                    padding: 12px;
                    border-radius: 6px;
                    border: 1px solid #c0ddf9;
                    font-size: 1.1rem;
                    color: #2d2d2d;
                    margin: 10px 0;
                '>
                    <strong>ID asignado:</strong> <span style='color: #3674B5; font-weight: bold;'>$id_mascota</span>
                </p>
                <p style='
                    background: white;
                    padding: 12px;
                    border-radius: 6px;
                    border: 1px solid #c0ddf9;
                    font-size: 1rem;
                    color: #2d2d2d;
                    margin: 10px 0;
                '>
                    <strong>Propietario:</strong> $propietario
                </p>
                <div style='margin-top: 20px;'>
                    <a href='../vista/consultarMas.php' style='
                        background: #3674B5;
                        color: white;
                        padding: 10px 20px;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: 600;
                        display: inline-block;
                        transition: all 0.3s ease;
                    ' onmouseover='this.style.background=\"#2a5d94\"' 
                       onmouseout='this.style.background=\"#3674B5\"'>
                        <i class=\"fas fa-paw\"></i> Volver a lista de Mascotas
                    </a>
                </div>
            </div>
            ";
        } else {
            echo "
            <div style='
                background: #fee;
                border: 2px solid #fcc;
                border-radius: 10px;
                padding: 25px;
                margin: 20px auto;
                max-width: 500px;
                text-align: center;
                font-family: \"Poppins\", sans-serif;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            '>
                <div style='
                    font-size: 48px;
                    color: #dc3545;
                    margin-bottom: 15px;
                '>❌</div>
                <h3 style='
                    color: #c33;
                    margin-bottom: 15px;
                    font-size: 1.5rem;
                '>Error al registrar mascota</h3>
                <p style='
                    background: white;
                    padding: 12px;
                    border-radius: 6px;
                    border: 1px solid #fcc;
                    font-size: 1rem;
                    color: #c33;
                    margin: 10px 0;
                '>
                    " . $conexion->error . "
                </p>
                <div style='margin-top: 20px;'>
                    <a href='javascript:history.back()' style='
                        background: #6c757d;
                        color: white;
                        padding: 10px 20px;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: 600;
                        display: inline-block;
                        transition: all 0.3s ease;
                    ' onmouseover='this.style.background=\"#5a6268\"' 
                       onmouseout='this.style.background=\"#6c757d\"'>
                        <i class=\"fas fa-arrow-left\"></i> Intentar de nuevo
                    </a>
                </div>
            </div>
            ";
        }
        $stmt->close();
    } else {
        echo "Error en prepare: " . $conexion->error;
    }
}

// Mostrar footer
mostrarFooter();

$conexion->close();
?>