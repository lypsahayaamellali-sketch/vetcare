<?php
// Establecer zona horaria correcta
date_default_timezone_set('America/Mexico_City');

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

// Procesar el formulario
if (isset($_POST['agendar_cita'])) {
    // Capturar datos del formulario
    $id_cliente = $_POST['id_cliente'];
    $id_mascota = $_POST['id_mascota'];
    $id_veterinario = $_POST['id_veterinario'];
    $id_servicio = $_POST['id_servicio'];
    $fecha_cita = $_POST['fecha_cita'];
    $hora_cita = $_POST['hora_cita'];
    $notas = $_POST['notas'];
    $id_estatus = 1; // Programada por defecto

    // OBTENER FECHA ACTUAL CORRECTAMENTE (solo fecha, sin hora)
    $fecha_actual = date('Y-m-d');
    
    // Validar que la fecha no sea en el pasado (SOLO FECHA, sin hora)
    if ($fecha_cita < $fecha_actual) {
        echo "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error - Supreme Vet Care</title>
            <link rel='stylesheet' href='css/busquedaeliminar.css'>
            <script src='https://kit.fontawesome.com/3697b8634a.js' crossorigin='anonymous'></script>
        </head>
        <body>
            <!-- ENCABEZADO -->
            <header class='encabezado'>
                <div class='contenedor-logo'>
                    <img src='imagenes/logo1.png' alt='Logo Supreme Vet Care' class='logo'>
                    <h1>Gestión Veterinaria</h1>
                </div>
            </header>

            <!-- BARRA DE NAVEGACIÓN -->
            <nav class='barra-navegacion'>
                <ul>
                    <li><a href='perfilRecep.html'><i class='fas fa-home'></i> Inicio</a></li>
                    <li><a href='iniciarSesion.html'><i class='fas fa-sign-out-alt'></i> Cerrar sesión</a></li>
                </ul>
            </nav>

            <div style='
                background: #fff3cd;
                border: 2px solid #ffeaa7;
                padding: 25px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
            '>
                <h3 style='color: #856404; margin-bottom: 15px;'>⚠️ Fecha no válida</h3>
                <p style='color: #856404; margin: 10px 0;'>
                    No puedes agendar citas en fechas pasadas.
                </p>
                <div style='margin-top: 20px;'>
                    <a href='agendarCita.php' style='
                        background: #ffc107;
                        color: #856404;
                        padding: 10px 20px;
                        text-decoration: none;
                        font-weight: 600;
                        display: inline-block;
                    '>
                        Intentar de nuevo
                    </a>
                </div>
            </div>

            <footer>
                <table class='tabla-pie'>
                  <tr>
                    <td class='columna-contacto'>
                      <center>
                        <p>VetCare <i class='far fa-copyright'></i>2025 . Team Nova</p>
                        <p>
                          <strong><i class='fas fa-map-marker-alt'></i></strong>
                          C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
                        </p>
                        <i class='fas fa-phone'></i> 55 8226 0659<br>    
                      </center>
                    </td>
                  </tr>
                </table>
              </footer>
        </body>
        </html>
        ";
        exit();
    }

    // CORREGIDO: Validar que no sea domingo - FORMA MEJORADA
    $fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha_cita);
    $fecha_dia_semana = (int)$fecha_obj->format('w'); // 0 = Domingo, 1 = Lunes, etc.
    
    if ($fecha_dia_semana === 0) {
        echo "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error - Supreme Vet Care</title>
            <link rel='stylesheet' href='css/busquedaeliminar.css'>
            <script src='https://kit.fontawesome.com/3697b8634a.js' crossorigin='anonymous'></script>
        </head>
        <body>
            <!-- ENCABEZADO -->
            <header class='encabezado'>
                <div class='contenedor-logo'>
                    <img src='imagenes/logo1.png' alt='Logo Supreme Vet Care' class='logo'>
                    <h1>Gestión Veterinaria</h1>
                </div>
            </header>

            <!-- BARRA DE NAVEGACIÓN -->
            <nav class='barra-navegacion'>
                <ul>
                    <li><a href='perfilRecep.html'><i class='fas fa-home'></i> Inicio</a></li>
                    <li><a href='iniciarSesion.html'><i class='fas fa-sign-out-alt'></i> Cerrar sesión</a></li>
                </ul>
            </nav>

            <div style='
                background: #fff3cd;
                border: 2px solid #ffeaa7;
                padding: 25px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
            '>
                <h3 style='color: #856404; margin-bottom: 15px;'>⚠️ Día no disponible</h3>
                <p style='color: #856404; margin: 10px 0;'>
                    No se pueden agendar citas los domingos. Por favor seleccione otro día.
                </p>
                <div style='margin-top: 20px;'>
                    <a href='agendarCita.php' style='
                        background: #ffc107;
                        color: #856404;
                        padding: 10px 20px;
                        text-decoration: none;
                        font-weight: 600;
                        display: inline-block;
                    '>
                        Intentar de nuevo
                    </a>
                </div>
            </div>

            <footer>
                <table class='tabla-pie'>
                  <tr>
                    <td class='columna-contacto'>
                      <center>
                        <p>VetCare <i class='far fa-copyright'></i>2025 . Team Nova</p>
                        <p>
                          <strong><i class='fas fa-map-marker-alt'></i></strong>
                          C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
                        </p>
                        <i class='fas fa-phone'></i> 55 8226 0659<br>    
                      </center>
                    </td>
                  </tr>
                </table>
              </footer>
        </body>
        </html>
        ";
        exit();
    }

    // Validación adicional: si es hoy, verificar que la hora no sea pasada
    if ($fecha_cita === $fecha_actual) {
        $hora_actual = date('H:i');
        if ($hora_cita <= $hora_actual) {
            echo "
            <!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <title>Error - Supreme Vet Care</title>
                <link rel='stylesheet' href='css/busquedaeliminar.css'>
                <script src='https://kit.fontawesome.com/3697b8634a.js' crossorigin='anonymous'></script>
            </head>
            <body>
                <!-- ENCABEZADO -->
                <header class='encabezado'>
                    <div class='contenedor-logo'>
                        <img src='imagenes/logo1.png' alt='Logo Supreme Vet Care' class='logo'>
                        <h1>Gestión Veterinaria</h1>
                    </div>
                </header>

                <!-- BARRA DE NAVEGACIÓN -->
                <nav class='barra-navegacion'>
                    <ul>
                        <li><a href='perfilRecep.html'><i class='fas fa-home'></i> Inicio</a></li>
                        <li><a href='iniciarSesion.html'><i class='fas fa-sign-out-alt'></i> Cerrar sesión</a></li>
                    </ul>
                </nav>

                <div style='
                    background: #fff3cd;
                    border: 2px solid #ffeaa7;
                    padding: 25px;
                    margin: 20px;
                    text-align: center;
                    font-family: Arial, sans-serif;
                '>
                    <h3 style='color: #856404; margin-bottom: 15px;'>⚠️ Hora no disponible</h3>
                    <p style='color: #856404; margin: 10px 0;'>
                        No puedes agendar citas en horas pasadas para el día de hoy.
                    </p>
                    <p style='color: #856404; font-size: 0.9rem; margin: 10px 0;'>
                        Hora seleccionada: $hora_cita | Hora actual: $hora_actual
                    </p>
                    <div style='margin-top: 20px;'>
                        <a href='agendarCita.php' style='
                            background: #ffc107;
                            color: #856404;
                            padding: 10px 20px;
                            text-decoration: none;
                            font-weight: 600;
                            display: inline-block;
                        '>
                            Intentar de nuevo
                        </a>
                    </div>
                </div>

                <footer>
                    <table class='tabla-pie'>
                      <tr>
                        <td class='columna-contacto'>
                          <center>
                            <p>VetCare <i class='far fa-copyright'></i>2025 . Team Nova</p>
                            <p>
                              <strong><i class='fas fa-map-marker-alt'></i></strong>
                              C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
                            </p>
                            <i class='fas fa-phone'></i> 55 8226 0659<br>    
                          </center>
                        </td>
                      </tr>
                    </table>
                  </footer>
            </body>
            </html>
            ";
            exit();
        }
    }

    // Calcular hora de finalización
    $duracion_servicio = $conexion->query("SELECT duracion FROM servicios WHERE id_servicio = '$id_servicio'");

    if ($duracion_servicio && $duracion_servicio->num_rows > 0) {
        $duracion_data = $duracion_servicio->fetch_assoc();
        preg_match('/(\d+)/', $duracion_data['duracion'], $matches);
        $duracion_minutos = isset($matches[1]) ? intval($matches[1]) : 30;
        $hora_fin = date('H:i:s', strtotime($hora_cita . ' + ' . $duracion_minutos . ' minutes'));
    } else {
        $hora_fin = date('H:i:s', strtotime($hora_cita . ' + 30 minutes'));
    }

    // Insertar la cita
    $sql = "INSERT INTO citas 
            (id_cliente, id_mascota, id_veterinario, id_servicio, id_estatus, fecha_cita, hora_cita, hora_fin, notas)
            VALUES 
            ('$id_cliente', '$id_mascota', '$id_veterinario', '$id_servicio', $id_estatus, '$fecha_cita', '$hora_cita', '$hora_fin', '$notas')";

    if ($conexion->query($sql) === TRUE) {
        $id_cita = $conexion->insert_id;
        echo "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Éxito - Supreme Vet Care</title>
            <link rel='stylesheet' href='css/busquedaeliminar.css'>
            <script src='https://kit.fontawesome.com/3697b8634a.js' crossorigin='anonymous'></script>
        </head>
        <body>
            <!-- ENCABEZADO -->
            <header class='encabezado'>
                <div class='contenedor-logo'>
                    <img src='imagenes/logo1.png' alt='Logo Supreme Vet Care' class='logo'>
                    <h1>Gestión Veterinaria</h1>
                </div>
            </header>

            <!-- BARRA DE NAVEGACIÓN -->
            <nav class='barra-navegacion'>
                <ul>
                    <li><a href='perfilRecep.html'><i class='fas fa-home'></i> Inicio</a></li>
                    <li><a href='iniciarSesion.html'><i class='fas fa-sign-out-alt'></i> Cerrar sesión</a></li>
                </ul>
            </nav>

            <div style='
                background: #f0f8ff;
                border: 2px solid #5dade2;
                padding: 25px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
            '>
                <h3 style='color: #3674B5; margin-bottom: 15px;'>✅ Cita agendada exitosamente</h3>
                <p style='color: #2d2d2d; margin: 10px 0;'>
                    <strong>ID de cita:</strong> #$id_cita
                </p>
                <div style='margin-top: 20px;'>
                    <a href='consultarCitas.php' style='
                        background: #3674B5;
                        color: white;
                        padding: 10px 20px;
                        text-decoration: none;
                        font-weight: 600;
                        display: inline-block;
                    '>
                        Ver todas las citas
                    </a>
                </div>
            </div>

            <footer>
                <table class='tabla-pie'>
                  <tr>
                    <td class='columna-contacto'>
                      <center>
                        <p>VetCare <i class='far fa-copyright'></i>2025 . Team Nova</p>
                        <p>
                          <strong><i class='fas fa-map-marker-alt'></i></strong>
                          C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
                        </p>
                        <i class='fas fa-phone'></i> 55 8226 0659<br>    
                      </center>
                    </td>
                  </tr>
                </table>
              </footer>
        </body>
        </html>
        ";
    } else {
        echo "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error - Supreme Vet Care</title>
            <link rel='stylesheet' href='css/busquedaeliminar.css'>
            <script src='https://kit.fontawesome.com/3697b8634a.js' crossorigin='anonymous'></script>
        </head>
        <body>
            <!-- ENCABEZADO -->
            <header class='encabezado'>
                <div class='contenedor-logo'>
                    <img src='imagenes/logo1.png' alt='Logo Supreme Vet Care' class='logo'>
                    <h1>Gestión Veterinaria</h1>
                </div>
            </header>

            <!-- BARRA DE NAVEGACIÓN -->
            <nav class='barra-navegacion'>
                <ul>
                    <li><a href='perfilRecep.html'><i class='fas fa-home'></i> Inicio</a></li>
                    <li><a href='iniciarSesion.html'><i class='fas fa-sign-out-alt'></i> Cerrar sesión</a></li>
                </ul>
            </nav>

            <div style='
                background: #fee;
                border: 2px solid #fcc;
                padding: 25px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
            '>
                <h3 style='color: #c33; margin-bottom: 15px;'>❌ Error al agendar cita</h3>
                <p style='color: #c33; margin: 10px 0;'>
                    " . $conexion->error . "
                </p>
                <div style='margin-top: 20px;'>
                    <a href='agendarCita.php' style='
                        background: #6c757d;
                        color: white;
                        padding: 10px 20px;
                        text-decoration: none;
                        font-weight: 600;
                        display: inline-block;
                    '>
                        Intentar de nuevo
                    </a>
                </div>
            </div>

            <footer>
                <table class='tabla-pie'>
                  <tr>
                    <td class='columna-contacto'>
                      <center>
                        <p>VetCare <i class='far fa-copyright'></i>2025 . Team Nova</p>
                        <p>
                          <strong><i class='fas fa-map-marker-alt'></i></strong>
                          C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
                        </p>
                        <i class='fas fa-phone'></i> 55 8226 0659<br>    
                      </center>
                    </td>
                  </tr>
                </table>
              </footer>
        </body>
        </html>
        ";
    }
    $conexion->close();
    exit();
}

// Obtener datos para los select
$clientes = $conexion->query("SELECT id_cliente, CONCAT(nombre, ' ', apellido_Pat, ' ', apellido_Mat) as nombre_completo FROM clientes ORDER BY nombre");
$veterinarios = $conexion->query("SELECT id_empleado, CONCAT(nombre, ' ', apellido_Pat) as nombre_completo FROM empleados WHERE puesto = 'Veterinario' ORDER BY nombre");
$servicios = $conexion->query("SELECT id_servicio, nombre, precio, duracion FROM servicios WHERE activo = 1 ORDER BY nombre");

// Obtener TODAS las mascotas para el JavaScript
$todasMascotas = $conexion->query("
    SELECT m.id_mascota, m.nombre, m.especie, m.raza, m.id_cliente,
           c.nombre as nombre_cliente, c.apellido_Pat, c.apellido_Mat
    FROM mascotas m 
    LEFT JOIN clientes c ON m.id_cliente = c.id_cliente 
    ORDER BY c.nombre, m.nombre
");

// Horarios disponibles (9am a 7:30pm) - Eliminamos 20:00 y 20:30
$horarios = [];
for ($hora = 9; $hora <= 19; $hora++) {
    $horarios[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
    $horarios[] = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':30';
}

// OBTENER FECHA MÍNIMA CORRECTAMENTE
$fecha_minima = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita - Supreme Vet Care</title>
    <link rel="stylesheet" href="css/busquedaeliminar.css">
    <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .contenido-principal {
            flex: 1;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .titulo-seccion {
            background: #3674B5;
            color: white;
            padding: 25px;
            margin-bottom: 30px;
            text-align: center;
            border: none;
        }

        .titulo-seccion h1 {
            font-size: 2rem;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .titulo-seccion p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 0.95rem;
            color: #0066cc;
        }

        .formulario-cita {
            background: white;
            padding: 30px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5ee;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #3674B5;
            background: white;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-submit {
            background: #3674B5;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #2a5d94;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            margin-top: 15px;
            transition: background 0.3s ease;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .required {
            color: #dc3545;
        }

        .hora-fin-info {
            margin-top: 10px;
            padding: 8px;
            background: #e7f3ff;
            font-size: 0.9rem;
            border: 1px solid #b3d9ff;
        }

        .date-info {
            color: #666;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        .success-message {
            color: #28a745;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        .warning-message {
            color: #ffc107;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .formulario-cita {
                padding: 20px;
            }
            
            .titulo-seccion {
                padding: 20px;
            }
            
            .titulo-seccion h1 {
                font-size: 1.6rem;
            }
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

    <div class="contenido-principal">
        <div class="titulo-seccion">
            <h1>Agendar Nueva Cita</h1>
            <p>Complete la información para programar una cita</p>
        </div>
        
        <div class="info-box">
            💡 <strong>Horario de atención:</strong> Lunes a Sábado de 9:00 AM a 8:80 PM, citas aceptadas solo hasta las 7:30.
            <br>
            📅 <strong>Fecha actual del sistema:</strong> <?php echo date('d/m/Y H:i'); ?>
        </div>

        <div class="formulario-cita">
            <form method="POST" action="" id="formCita" onsubmit="return validarFormulario()">
                <div class="form-group">
                    <label for="id_cliente">Cliente <span class="required">*</span></label>
                    <select name="id_cliente" id="id_cliente" class="form-control" required onchange="filtrarMascotas(this.value)">
                        <option value="">Seleccione un cliente</option>
                        <?php while($cliente = $clientes->fetch_assoc()): ?>
                            <option value="<?php echo $cliente['id_cliente']; ?>">
                                <?php echo $cliente['nombre_completo']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_mascota">Mascota <span class="required">*</span></label>
                    <select name="id_mascota" id="id_mascota" class="form-control" required>
                        <option value="">Primero seleccione un cliente</option>
                        <?php 
                        if ($todasMascotas && $todasMascotas->num_rows > 0) {
                            while($mascota = $todasMascotas->fetch_assoc()) {
                                echo '<option value="' . $mascota['id_mascota'] . '" data-cliente="' . $mascota['id_cliente'] . '" style="display:none;">';
                                echo $mascota['nombre'] . ' - ' . $mascota['especie'] . ' (' . $mascota['raza'] . ')';
                                echo '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="id_veterinario">Veterinario <span class="required">*</span></label>
                        <select name="id_veterinario" id="id_veterinario" class="form-control" required>
                            <option value="">Seleccione un veterinario</option>
                            <?php while($vet = $veterinarios->fetch_assoc()): ?>
                                <option value="<?php echo $vet['id_empleado']; ?>">
                                    <?php echo $vet['nombre_completo']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_servicio">Servicio <span class="required">*</span></label>
                        <select name="id_servicio" id="id_servicio" class="form-control" required>
                            <option value="">Seleccione un servicio</option>
                            <?php while($servicio = $servicios->fetch_assoc()): 
                                preg_match('/(\d+)/', $servicio['duracion'], $matches);
                                $duracion_minutos = isset($matches[1]) ? intval($matches[1]) : 30;
                            ?>
                                <option value="<?php echo $servicio['id_servicio']; ?>" 
                                        data-precio="<?php echo $servicio['precio']; ?>"
                                        data-duracion="<?php echo $duracion_minutos; ?>">
                                    <?php echo $servicio['nombre']; ?> - $<?php echo $servicio['precio']; ?> (<?php echo $servicio['duracion']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="fecha_cita">Fecha de la cita <span class="required">*</span></label>
                        <input type="date" name="fecha_cita" id="fecha_cita" class="form-control" required 
                               min="<?php echo $fecha_minima; ?>">
                        <small class="date-info">💡 Lunes a Sábado únicamente. Domingos no disponibles.</small>
                        <div class="error-message" id="error-fecha"></div>
                        <div class="success-message" id="success-fecha"></div>
                        <div class="warning-message" id="warning-fecha"></div>
                    </div>

                    <div class="form-group">
                        <label for="hora_cita">Hora de la cita <span class="required">*</span></label>
                        <select name="hora_cita" id="hora_cita" class="form-control" required>
                            <option value="">Seleccione una hora</option>
                            <?php foreach($horarios as $hora): ?>
                                <option value="<?php echo $hora; ?>"><?php echo $hora; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="error-message" id="error-hora"></div>
                        <div class="warning-message" id="warning-hora"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notas">Observaciones o notas</label>
                    <textarea name="notas" id="notas" class="form-control" rows="4" placeholder="Describa el motivo de la consulta o alguna observación importante..."></textarea>
                </div>

                <button type="submit" name="agendar_cita" class="btn-submit">
                    📅 Agendar Cita
                </button>

                <a href="consultarCitas.php" class="btn-back" style="display: block; text-align: center;">
                    ← Volver a Lista de Citas
                </a>
            </form>
        </div>
    </div>

   <?php require "footer.php"; ?>

    <script>
        // Array para almacenar todas las mascotas
        const todasLasMascotas = [];

        // Inicializar el array con las mascotas disponibles
        document.addEventListener('DOMContentLoaded', function() {
            const opcionesMascotas = document.querySelectorAll('#id_mascota option[data-cliente]');
            opcionesMascotas.forEach(opcion => {
                todasLasMascotas.push({
                    id: opcion.value,
                    cliente: opcion.getAttribute('data-cliente'),
                    texto: opcion.textContent,
                    elemento: opcion
                });
            });

            // Configurar validación de fecha y hora
            configurarValidacionFecha();
            configurarValidacionHora();
        });

        function filtrarMascotas(idClienteSeleccionado) {
            const selectMascota = document.getElementById('id_mascota');
            
            // Ocultar todas las opciones primero
            todasLasMascotas.forEach(mascota => {
                mascota.elemento.style.display = 'none';
            });
            
            // Mostrar solo las mascotas del cliente seleccionado
            if (idClienteSeleccionado) {
                const mascotasDelCliente = todasLasMascotas.filter(mascota => 
                    mascota.cliente === idClienteSeleccionado
                );
                
                if (mascotasDelCliente.length > 0) {
                    mascotasDelCliente.forEach(mascota => {
                        mascota.elemento.style.display = 'block';
                    });
                    // Seleccionar la primera mascota por defecto
                    selectMascota.value = mascotasDelCliente[0].id;
                } else {
                    // Si no tiene mascotas
                    selectMascota.innerHTML = '<option value="">Este cliente no tiene mascotas registradas</option>';
                }
            } else {
                selectMascota.innerHTML = '<option value="">Primero seleccione un cliente</option>';
            }
        }

        // Configurar validación de fecha para domingos y fechas pasadas
        function configurarValidacionFecha() {
            const fechaInput = document.getElementById('fecha_cita');
            
            // Validar fecha cuando cambia
            fechaInput.addEventListener('change', function() {
                validarFecha(this.value);
            });
            
            // Validar fecha cuando se escribe manualmente
            fechaInput.addEventListener('input', function() {
                validarFecha(this.value);
            });
        }

        // Configurar validación de hora
        function configurarValidacionHora() {
            const horaSelect = document.getElementById('hora_cita');
            
            horaSelect.addEventListener('change', function() {
                validarHora(this.value);
            });
        }

        function validarFecha(fechaSeleccionada) {
            const errorFecha = document.getElementById('error-fecha');
            const successFecha = document.getElementById('success-fecha');
            const warningFecha = document.getElementById('warning-fecha');
            const fechaInput = document.getElementById('fecha_cita');
            
            // Limpiar mensajes
            errorFecha.style.display = 'none';
            successFecha.style.display = 'none';
            warningFecha.style.display = 'none';
            errorFecha.textContent = '';
            successFecha.textContent = '';
            warningFecha.textContent = '';
            fechaInput.style.borderColor = '#e1e5ee';
            
            if (!fechaSeleccionada) return true;
            
            // CORRECCIÓN: Agregar hora para evitar problemas de zona horaria
            const fecha = new Date(fechaSeleccionada + 'T12:00:00');
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            
            // CORRECCIÓN: Calcular día de la semana CORRECTAMENTE
            const diaSemana = fecha.getDay(); // 0 = Domingo, 1 = Lunes, 2 = Martes, 3 = Miércoles, 4 = Jueves, 5 = Viernes, 6 = Sábado
            
            // CORREGIDO: Validar que no sea domingo (0)
            if (diaSemana === 0) {
                errorFecha.textContent = '❌ No se pueden agendar citas los domingos. Por favor seleccione otro día.';
                errorFecha.style.display = 'block';
                fechaInput.style.borderColor = '#dc3545';
                return false;
            }
            
            // Validar que no sea fecha pasada (SOLO FECHA, sin hora)
            if (fecha < hoy) {
                errorFecha.textContent = '❌ No puedes agendar citas en fechas pasadas. Por favor seleccione una fecha válida.';
                errorFecha.style.display = 'block';
                fechaInput.style.borderColor = '#dc3545';
                return false;
            }
            
            // Si es hoy, mostrar advertencia sobre horas disponibles
            if (fecha.toDateString() === hoy.toDateString()) {
                warningFecha.textContent = '⚠️ Para hoy, solo se pueden agendar horas futuras.';
                warningFecha.style.display = 'block';
                fechaInput.style.borderColor = '#ffc107';
            } else {
                // Si pasa todas las validaciones, mostrar mensaje de éxito
                const diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                const fechaFormateada = fechaSeleccionada.split('-').reverse().join('/');
                successFecha.textContent = `✅ ${diasSemana[diaSemana]} ${fechaFormateada} - Fecha válida`;
                successFecha.style.display = 'block';
                fechaInput.style.borderColor = '#28a745';
            }
            
            // Validar hora también si ya hay una seleccionada
            const horaSeleccionada = document.getElementById('hora_cita').value;
            if (horaSeleccionada) {
                validarHora(horaSeleccionada);
            }
            
            return true;
        }

        function validarHora(horaSeleccionada) {
            const errorHora = document.getElementById('error-hora');
            const warningHora = document.getElementById('warning-hora');
            const horaSelect = document.getElementById('hora_cita');
            const fechaSeleccionada = document.getElementById('fecha_cita').value;
            
            // Limpiar mensajes
            errorHora.style.display = 'none';
            warningHora.style.display = 'none';
            errorHora.textContent = '';
            warningHora.textContent = '';
            horaSelect.style.borderColor = '#e1e5ee';
            
            if (!horaSeleccionada || !fechaSeleccionada) return true;
            
            const hoy = new Date();
            const fechaCita = new Date(fechaSeleccionada + 'T12:00:00');
            
            // Si la cita es para hoy, validar que la hora no sea pasada
            if (fechaCita.toDateString() === hoy.toDateString()) {
                const horaActual = hoy.getHours().toString().padStart(2, '0') + ':' + 
                                 hoy.getMinutes().toString().padStart(2, '0');
                
                if (horaSeleccionada <= horaActual) {
                    errorHora.textContent = `❌ No puedes agendar citas en horas pasadas para hoy. Hora actual: ${horaActual}`;
                    errorHora.style.display = 'block';
                    horaSelect.style.borderColor = '#dc3545';
                    return false;
                } else {
                    warningHora.textContent = `⚠️ Cita agendada para hoy a las ${horaSeleccionada}`;
                    warningHora.style.display = 'block';
                    horaSelect.style.borderColor = '#ffc107';
                }
            }
            
            return true;
        }

        // Validación completa del formulario
        function validarFormulario() {
            const fechaInput = document.getElementById('fecha_cita');
            const horaSelect = document.getElementById('hora_cita');
            
            if (!validarFecha(fechaInput.value)) {
                fechaInput.focus();
                return false;
            }
            
            if (!validarHora(horaSelect.value)) {
                horaSelect.focus();
                return false;
            }
            
            return true;
        }

        // Mostrar hora de fin cuando se seleccione servicio y hora
        function actualizarHoraFin() {
            const servicioSelect = document.getElementById('id_servicio');
            const horaSelect = document.getElementById('hora_cita');
            const servicioSeleccionado = servicioSelect.options[servicioSelect.selectedIndex];
            const horaSeleccionada = horaSelect.value;
            
            if (servicioSeleccionado.value && horaSeleccionada) {
                const duracion = parseInt(servicioSeleccionado.getAttribute('data-duracion')) || 30;
                
                const [horas, minutos] = horaSeleccionada.split(':').map(Number);
                const totalMinutosInicio = horas * 60 + minutos;
                const totalMinutosFin = totalMinutosInicio + duracion;
                const horasFin = Math.floor(totalMinutosFin / 60);
                const minutosFin = totalMinutosFin % 60;
                const horaFinFormateada = `${horasFin.toString().padStart(2, '0')}:${minutosFin.toString().padStart(2, '0')}`;
                
                let horaFinElement = document.getElementById('hora-fin');
                if (!horaFinElement) {
                    horaFinElement = document.createElement('div');
                    horaFinElement.id = 'hora-fin';
                    horaFinElement.className = 'hora-fin-info';
                    horaSelect.parentNode.appendChild(horaFinElement);
                }
                horaFinElement.innerHTML = `⏰ <strong>Hora de finalización estimada:</strong> ${horaFinFormateada}`;
            } else {
                const horaFinElement = document.getElementById('hora-fin');
                if (horaFinElement) {
                    horaFinElement.remove();
                }
            }
        }

        // Agregar event listeners
        document.getElementById('id_servicio').addEventListener('change', actualizarHoraFin);
        document.getElementById('hora_cita').addEventListener('change', function() {
            actualizarHoraFin();
            validarHora(this.value);
        });
    </script>
</body>
</html>

<?php $conexion->close(); ?>