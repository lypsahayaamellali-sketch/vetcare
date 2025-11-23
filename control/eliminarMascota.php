<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "vetcare";

$conexion = mysqli_connect($server, $user, $pass, $db);

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Función para calcular edad
function calcularEdad($fecha_nacimiento) {
    $nacimiento = new DateTime($fecha_nacimiento);
    $hoy = new DateTime();
    $diferencia = $hoy->diff($nacimiento);
    
    $edad_texto = '';
    if ($diferencia->y > 0) {
        $edad_texto .= $diferencia->y . ' año' . ($diferencia->y != 1 ? 's' : '');
        if ($diferencia->m > 0) {
            $edad_texto .= ' ' . $diferencia->m . ' mes' . ($diferencia->m != 1 ? 'es' : '');
        }
    } else {
        $edad_texto = $diferencia->m . ' mes' . ($diferencia->m != 1 ? 'es' : '');
    }
    
    return $edad_texto;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Mascota - Supreme Vet Care</title>
    <link rel="stylesheet" href="../vista/css/estilos_index.css">
    <link rel="stylesheet" href="../vista/css/estilos_insertar.css">
    <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    <style>
        .contenedor-eliminar {
            max-width: 700px;
            margin: 20px auto;
            padding: 30px;
            background: #f0f8ff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 5px solid #d9534f;
        }

        .info-mascota {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 5px solid #d9534f;
        }

        .advertencia {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
            text-align: center;
        }

        .exito {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .btn-eliminar {
            background: #d9534f;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin: 10px 0;
            transition: all 0.3s ease;
        }

        .btn-eliminar:hover {
            background: #c9302c;
            transform: translateY(-2px);
        }

        .btn-cancelar {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-cancelar:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .campo {
            margin: 10px 0;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #d9534f;
        }

        .campo strong {
            color: #0b3d91;
        }

        .icono-eliminar {
            text-align: center;
            font-size: 40px;
            color: #d9534f;
            margin-bottom: 15px;
        }

        h1 {
            text-align: center;
            color: #d9534f;
            margin-bottom: 20px;
        }

        .info-cliente {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 4px;
            margin: 5px 0;
            border-left: 3px solid #3674B5;
        }
        
        .edad-info {
            background: #fff3cd;
            padding: 8px;
            border-radius: 4px;
            margin: 5px 0;
            border-left: 3px solid #ffc107;
            font-weight: bold;
        }
    </style>
</head>
<body>
<header class="encabezado">
    <div class="contenedor-logo">
        <img src="../vista/imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
        <h1>Gestión Veterinaria</h1>
    </div>
</header>

<nav class="barra-navegacion">
    <ul>
        <li><a href="../vista/perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
        <li><a href="../vista/iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
</nav>

<main class="contenido">
    <div class="contenedor-eliminar">
        <div class="icono-eliminar">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <h1>Eliminar Mascota</h1>

        <?php
        // Verificar que se recibió el ID de la mascota
        if (!isset($_GET['id_mascota'])) {
            echo "<div class='advertencia'>
                    <h3>❌ Error</h3>
                    <p>No se especificó el ID de la mascota a eliminar.</p>
                  </div>
                  <center>
                    <a href='../vista/consultarMas.php' class='btn-cancelar'>← Volver a la lista de Mascotas</a>
                  </center>";
            mysqli_close($conexion);
            exit;
        }

        $id_mascota = mysqli_real_escape_string($conexion, $_GET['id_mascota']);

        // Confirmación de eliminación
        if (isset($_POST['confirmar_eliminar'])) {
            $eliminar = "DELETE FROM mascotas WHERE id_mascota = '$id_mascota'";
            $resultado = mysqli_query($conexion, $eliminar);

            if ($resultado) {
                echo "<div class='exito'>
                        <h3>✅ Mascota eliminada correctamente</h3>
                        <p>La mascota con ID <strong>'$id_mascota'</strong> ha sido eliminada permanentemente.</p>
                      </div>
                      <center>
                        <a href='../vista/consultarMas.php' class='btn-cancelar'>← Volver a la lista de Mascotas</a>
                      </center>";
            } else {
                echo "<div class='advertencia'>
                        <h3>❌ Error al eliminar mascota</h3>
                        <p>Error: " . mysqli_error($conexion) . "</p>
                        <p>No se pudo eliminar la mascota. Puede que tenga registros relacionados.</p>
                      </div>
                      <center>
                        <a href='../vista/consultarMas.php' class='btn-cancelar'>← Volver a la lista de Mascotas</a>
                      </center>";
            }
        }
        // Cancelación
        elseif (isset($_POST['cancelar'])) {
            echo "<div class='exito'>
                    <h3>✅ Eliminación cancelada</h3>
                    <p>La mascota <strong>'$id_mascota'</strong> no fue eliminada.</p>
                  </div>
                  <center>
                    <a href='../vista/consultarMas.php' class='btn-cancelar'>← Volver a la lista de Mascotas</a>
                  </center>";
        }
        // Mostrar datos antes de eliminar
        else {
            // Consulta para obtener los datos de la mascota
            $consulta = "SELECT * FROM mascotas WHERE id_mascota = '$id_mascota'";
            $resultado = mysqli_query($conexion, $consulta);

            if (mysqli_num_rows($resultado) > 0) {
                $mascota = mysqli_fetch_assoc($resultado);
                
                // Intentar obtener información del cliente si existe la relación
                $info_cliente = "";
                if (!empty($mascota['id_cliente'])) {
                    $consulta_cliente = "SELECT nombre, apellido_Pat, apellido_Mat, correo, whatsapp 
                                       FROM clientes 
                                       WHERE id_cliente = '" . mysqli_real_escape_string($conexion, $mascota['id_cliente']) . "'";
                    $resultado_cliente = mysqli_query($conexion, $consulta_cliente);
                    
                    if (mysqli_num_rows($resultado_cliente) > 0) {
                        $cliente = mysqli_fetch_assoc($resultado_cliente);
                        $nombre_cliente = $cliente['nombre'] . ' ' . $cliente['apellido_Pat'] . ' ' . $cliente['apellido_Mat'];
                        $info_cliente = "<div class='info-cliente'>
                            <strong>Propietario:</strong> " . htmlspecialchars($nombre_cliente) . "<br>
                            <strong>ID Cliente:</strong> " . htmlspecialchars($mascota['id_cliente']) . "<br>
                            <strong>Correo:</strong> " . htmlspecialchars($cliente['correo']) . "<br>
                            <strong>WhatsApp:</strong> " . htmlspecialchars($cliente['whatsapp']) . "
                        </div>";
                    } else {
                        $info_cliente = "<div class='info-cliente'>
                            <strong>ID Cliente:</strong> " . htmlspecialchars($mascota['id_cliente']) . "<br>
                            <em>Información del cliente no disponible</em>
                        </div>";
                    }
                } else {
                    $info_cliente = "<div class='info-cliente'>
                        <em>No hay cliente asignado</em>
                    </div>";
                }
                
                $fecha_nacimiento_formateada = date('d/m/Y', strtotime($mascota['fecha_nacimiento']));
                $edad = calcularEdad($mascota['fecha_nacimiento']);
                ?>
                <div class="advertencia">
                    <h3>⚠️ CONFIRMACIÓN REQUERIDA</h3>
                    <p>Estás a punto de eliminar permanentemente una mascota. Esta acción <strong>NO SE PUEDE DESHACER</strong>.</p>
                </div>

                <div class="info-mascota">
                    <h3>Información de la mascota:</h3>

                    <div class="campo"><strong>ID:</strong> <?php echo htmlspecialchars($mascota['id_mascota']); ?></div>
                    <div class="campo"><strong>Nombre:</strong> <?php echo htmlspecialchars($mascota['nombre']); ?></div>
                    <div class="campo"><strong>Propietario:</strong> <?php echo htmlspecialchars($mascota['propietario']); ?></div>
                    <div class="campo"><strong>Especie:</strong> <?php echo htmlspecialchars($mascota['especie']); ?></div>
                    <div class="campo"><strong>Raza:</strong> <?php echo htmlspecialchars($mascota['raza']); ?></div>
                    <div class="campo"><strong>Fecha de Nacimiento:</strong> <?php echo $fecha_nacimiento_formateada; ?></div>
                    <div class="edad-info"><strong>Edad:</strong> <?php echo $edad; ?></div>
                    <div class="campo"><strong>Peso:</strong> <?php echo htmlspecialchars($mascota['peso']); ?> kg</div>
                    
                    <?php echo $info_cliente; ?>
                    
                    <div class="campo"><strong>Fecha de registro:</strong> <?php echo htmlspecialchars($mascota['fecha_registro']); ?></div>
                </div>

                <form method="POST" action="eliminarMascota.php?id_mascota=<?php echo urlencode($id_mascota); ?>">
                    <input type="hidden" name="id_mascota" value="<?php echo htmlspecialchars($mascota['id_mascota']); ?>">
                    <button type="submit" name="confirmar_eliminar" class="btn-eliminar">🗑️ CONFIRMAR ELIMINACIÓN</button>
                    <button type="submit" name="cancelar" class="btn-cancelar">✋ CANCELAR</button>
                </form>
                <?php
            } else {
                echo "<div class='advertencia'>
                        <h3>❌ Mascota no encontrada</h3>
                        <p>No se encontró ninguna mascota con el ID <strong>'$id_mascota'</strong>.</p>
                        <p>Verifica que el ID sea correcto y que la mascota exista en la base de datos.</p>
                      </div>
                      <center>
                        <a href='../vista/consultarMas.php' class='btn-cancelar'>← Volver a la lista de Mascotas</a>
                      </center>";
            }
        }

        mysqli_close($conexion);
        ?>
    </div>
</main>

<?php require "../vista/footer.php"; ?>
</body>
</html>