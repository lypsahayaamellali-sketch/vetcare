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
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $nombre_completo = $_POST['nombre_completo'];
    $tipo_usuario = $_POST['tipo_usuario'];
    $id_empleado = $_POST['id_empleado'];
    $activo = $_POST['activo'];
    
    // Encriptar contraseña
    $contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);
    
    // Obtener fecha actual
    $fecha_creacion = date('Y-m-d H:i:s');

    // 1. Verificar si el usuario ya existe
    $consultaUsuario = "SELECT id FROM usuarios WHERE usuario = '$usuario'";
    $resultadoUsuario = $conexion->query($consultaUsuario);
    
    if ($resultadoUsuario && $resultadoUsuario->num_rows > 0) {
        echo "
        <div style='
            background: #fff3cd;
            border: 2px solid #ffeaa7;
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
                color: #ffc107;
                margin-bottom: 15px;
            '>⚠️</div>
            <h3 style='
                color: #856404;
                margin-bottom: 15px;
                font-size: 1.5rem;
            '>Usuario ya existe</h3>
            <p style='
                background: white;
                padding: 12px;
                border-radius: 6px;
                border: 1px solid #ffeaa7;
                font-size: 1rem;
                color: #856404;
                margin: 10px 0;
            '>
                El nombre de usuario <strong>'$usuario'</strong> ya está registrado en el sistema.
            </p>
            <div style='margin-top: 20px;'>
                <a href='javascript:history.back()' style='
                    background: #ffc107;
                    color: #856404;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                ' onmouseover='this.style.background=\"#e0a800\"' 
                   onmouseout='this.style.background=\"#ffc107\"'>
                    <i class=\"fas fa-arrow-left\"></i> Intentar con otro usuario
                </a>
            </div>
        </div>
        ";
    } 
    // 2. Verificar si el empleado existe
    else {
        $consultaEmpleado = "SELECT id_empleado FROM empleados WHERE id_empleado = '$id_empleado'";
        $resultadoEmpleado = $conexion->query($consultaEmpleado);
        
        if ($resultadoEmpleado && $resultadoEmpleado->num_rows == 0) {
            echo "
            <div style='
                background: #fff3cd;
                border: 2px solid #ffeaa7;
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
                    color: #ffc107;
                    margin-bottom: 15px;
                '>⚠️</div>
                <h3 style='
                    color: #856404;
                    margin-bottom: 15px;
                    font-size: 1.5rem;
                '>Empleado no encontrado</h3>
                <p style='
                    background: white;
                    padding: 12px;
                    border-radius: 6px;
                    border: 1px solid #ffeaa7;
                    font-size: 1rem;
                    color: #856404;
                    margin: 10px 0;
                '>
                    El ID de empleado <strong>'$id_empleado'</strong> no existe en la base de datos.
                </p>
                <p style='color: #856404; margin: 10px 0;'>
                    Primero debe registrar al empleado antes de crear su usuario.
                </p>
                <div style='margin-top: 20px;'>
                    <a href='javascript:history.back()' style='
                        background: #ffc107;
                        color: #856404;
                        padding: 10px 20px;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: 600;
                        display: inline-block;
                        transition: all 0.3s ease;
                        margin: 5px;
                    ' onmouseover='this.style.background=\"#e0a800\"' 
                       onmouseout='this.style.background=\"#ffc107\"'>
                        <i class=\"fas fa-arrow-left\"></i> Corregir ID Empleado
                    </a>
                    <a href='../vista/consultarEmp.php' style='
                        background: #17a2b8;
                        color: white;
                        padding: 10px 20px;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: 600;
                        display: inline-block;
                        transition: all 0.3s ease;
                        margin: 5px;
                    ' onmouseover='this.style.background=\"#138496\"' 
                       onmouseout='this.style.background=\"#17a2b8\"'>
                        <i class=\"fas fa-users\"></i> Ver Empleados
                    </a>
                </div>
            </div>
            ";
        } else {
            // Insertar nuevo usuario
            $sql = "INSERT INTO usuarios 
                (usuario, contraseña, nombre_completo, tipo_usuario, id_empleado, fecha_creacion, activo)
                VALUES 
                ('$usuario', '$contrasena_encriptada', '$nombre_completo', '$tipo_usuario', '$id_empleado', '$fecha_creacion', $activo)";

            if ($conexion->query($sql) === TRUE) {
                $nuevo_id = $conexion->insert_id;
                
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
                    '>Usuario registrado exitosamente</h3>
                    <div style='
                        background: white;
                        padding: 15px;
                        border-radius: 6px;
                        border: 1px solid #c0ddf9;
                        margin: 10px 0;
                        text-align: left;
                    '>
                        <p style='margin: 8px 0;'><strong>ID asignado:</strong> <span style='color: #3674B5;'>$nuevo_id</span></p>
                        <p style='margin: 8px 0;'><strong>Usuario:</strong> $usuario</p>
                        <p style='margin: 8px 0;'><strong>Nombre:</strong> $nombre_completo</p>
                        <p style='margin: 8px 0;'><strong>Tipo de usuario:</strong> $tipo_usuario</p>
                        <p style='margin: 8px 0;'><strong>ID Empleado:</strong> $id_empleado</p>
                        <p style='margin: 8px 0;'><strong>Estado:</strong> " . ($activo == 1 ? 'Activo' : 'Inactivo') . "</p>
                        <p style='margin: 8px 0;'><strong>Fecha de registro:</strong> $fecha_creacion</p>
                    </div>
                    <div style='margin-top: 20px;'>
                        <a href='../vista/consultarUser.php' style='
                            background: #3674B5;
                            color: white;
                            padding: 10px 20px;
                            text-decoration: none;
                            border-radius: 5px;
                            font-weight: 600;
                            display: inline-block;
                            transition: all 0.3s ease;
                            margin: 5px;
                        ' onmouseover='this.style.background=\"#2a5d94\"' 
                           onmouseout='this.style.background=\"#3674B5\"'>
                            <i class=\"fas fa-users\"></i> Ver lista de Usuarios
                        </a>
                        <a href='../vista/agregarUsuario.html' style='
                            background: #28a745;
                            color: white;
                            padding: 10px 20px;
                            text-decoration: none;
                            border-radius: 5px;
                            font-weight: 600;
                            display: inline-block;
                            transition: all 0.3s ease;
                            margin: 5px;
                        ' onmouseover='this.style.background=\"#218838\"' 
                           onmouseout='this.style.background=\"#28a745\"'>
                            <i class=\"fas fa-user-plus\"></i> Agregar otro usuario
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
                    '>Error al registrar usuario</h3>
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
        }
    }
}

// Mostrar footer
mostrarFooter();

$conexion->close();
?>