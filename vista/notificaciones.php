<?php
session_start();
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

// En un sistema real, aquí obtendrías el ID del veterinario de la sesión
$id_veterinario = 'EMP-250001'; // Cambia según el veterinario logueado

// Obtener información del veterinario
$veterinario_info = $conexion->query("
    SELECT CONCAT(nombre, ' ', apellido_Pat) as nombre_completo 
    FROM empleados 
    WHERE id_empleado = '$id_veterinario'
");
$veterinario = $veterinario_info->fetch_assoc();

// Marcar notificación como leída
if (isset($_POST['marcar_leida'])) {
    $id_notificacion = $_POST['id_notificacion'];
    $conexion->query("UPDATE notificaciones SET leida = TRUE WHERE id_notificacion = $id_notificacion");
    header("Location: notificaciones.php?leida=1");
    exit();
}

// Marcar todas como leídas
if (isset($_POST['marcar_todas_leidas'])) {
    $conexion->query("UPDATE notificaciones SET leida = TRUE WHERE id_veterinario = '$id_veterinario'");
    header("Location: notificaciones.php?todas_leidas=1");
    exit();
}

// Eliminar notificación
if (isset($_POST['eliminar_notificacion'])) {
    $id_notificacion = $_POST['id_notificacion'];
    $conexion->query("DELETE FROM notificaciones WHERE id_notificacion = $id_notificacion");
    header("Location: notificaciones.php?eliminada=1");
    exit();
}

// Eliminar todas las leídas
if (isset($_POST['eliminar_todas_leidas'])) {
    $conexion->query("DELETE FROM notificaciones WHERE id_veterinario = '$id_veterinario' AND leida = TRUE");
    header("Location: notificaciones.php?eliminadas_leidas=1");
    exit();
}

// Obtener notificaciones del veterinario
$notificaciones = $conexion->query("
    SELECT n.*, c.fecha_cita, c.hora_cita, es.nombre_estatus
    FROM notificaciones n
    LEFT JOIN citas c ON n.id_cita = c.id_cita
    LEFT JOIN estatus_citas es ON c.id_estatus = es.id_estatus
    WHERE n.id_veterinario = '$id_veterinario'
    ORDER BY n.fecha_creacion DESC
");

// Contar notificaciones no leídas
$notificaciones_no_leidas = $conexion->query("
    SELECT COUNT(*) as total 
    FROM notificaciones 
    WHERE id_veterinario = '$id_veterinario' AND leida = FALSE
")->fetch_assoc()['total'];

// Contar total de notificaciones
$total_notificaciones = $conexion->query("
    SELECT COUNT(*) as total 
    FROM notificaciones 
    WHERE id_veterinario = '$id_veterinario'
")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones - Supreme Vet Care</title>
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
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }

        .titulo-seccion {
            background: #3674B5;
            color: white;
            padding: 25px;
            margin-bottom: 20px;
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

        .header-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .info-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            font-weight: 600;
        }

        .btn-citas {
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-weight: 600;
            transition: background 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-citas:hover {
            background: #218838;
        }

        .acciones-globales {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn-global {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-global:hover {
            background: #5a6268;
        }

        .btn-eliminar {
            background: #dc3545;
        }

        .btn-eliminar:hover {
            background: #c82333;
        }

        .notificaciones-lista {
            background: white;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .notificacion-item {
            border-bottom: 1px solid #e1e5ee;
            padding: 20px;
            transition: background 0.3s ease;
        }

        .notificacion-item:hover {
            background: #f8f9fa;
        }

        .notificacion-item.no-leida {
            border-left: 5px solid #dc3545;
            background: #fff5f5;
        }

        .notificacion-item.leida {
            border-left: 5px solid #28a745;
            background: #f8fff9;
        }

        .notificacion-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .notificacion-mensaje {
            font-size: 1rem;
            color: #2d2d2d;
            line-height: 1.5;
            flex: 1;
        }

        .notificacion-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .notificacion-fecha {
            font-size: 0.85rem;
            color: #666;
        }

        .notificacion-estatus {
            font-size: 0.8rem;
            padding: 3px 8px;
            background: #e9ecef;
            color: #495057;
        }

        .notificacion-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn-accion {
            background: #3674B5;
            color: white;
            border: none;
            padding: 6px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-accion:hover {
            background: #2a5d94;
        }

        .btn-leida {
            background: #28a745;
        }

        .btn-leida:hover {
            background: #218838;
        }

        .btn-eliminar-notif {
            background: #dc3545;
        }

        .btn-eliminar-notif:hover {
            background: #c82333;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            background: white;
            border: none;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #999;
        }

        .mensaje-exito {
            background: #d4edda;
            border: 2px solid #c3e6cb;
            padding: 15px;
            margin-bottom: 20px;
            color: #155724;
            text-align: center;
        }

        @media (max-width: 768px) {
            .header-info {
                flex-direction: column;
                align-items: stretch;
            }
            
            .notificacion-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .notificacion-info {
                align-items: flex-start;
            }
            
            .contenido-principal {
                padding: 10px;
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
            <li><a href="perfilVeterinario.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="misCitas.php"><i class="fas fa-calendar"></i> Mis Citas</a></li>
            <li><a href="notificaciones.php"><i class="fas fa-bell"></i> Notificaciones</a></li>
            <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <div class="contenido-principal">
        <div class="titulo-seccion">
            <h1>🔔 Mis Notificaciones</h1>
            <p>Notificaciones del Dr. <?php echo $veterinario['nombre_completo']; ?></p>
            
            <div class="header-info">
                <div class="info-badge">
                    📨 Total: <?php echo $total_notificaciones; ?>
                </div>
                <div class="info-badge">
                    📬 No leídas: <?php echo $notificaciones_no_leidas; ?>
                </div>
                <a href="misCitas.php" class="btn-citas">
                    📋 Ver Mis Citas
                </a>
            </div>
        </div>
        
        <!-- Mensajes de éxito -->
        <?php if (isset($_GET['leida'])): ?>
            <div class="mensaje-exito">✅ Notificación marcada como leída</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['todas_leidas'])): ?>
            <div class="mensaje-exito">✅ Todas las notificaciones marcadas como leídas</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['eliminada'])): ?>
            <div class="mensaje-exito">✅ Notificación eliminada</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['eliminadas_leidas'])): ?>
            <div class="mensaje-exito">✅ Notificaciones leídas eliminadas</div>
        <?php endif; ?>

        <!-- Acciones globales -->
        <?php if ($total_notificaciones > 0): ?>
            <div class="acciones-globales">
                <?php if ($notificaciones_no_leidas > 0): ?>
                    <form method="POST">
                        <button type="submit" name="marcar_todas_leidas" class="btn-global">
                            📪 Marcar todas como leídas
                        </button>
                    </form>
                <?php endif; ?>
                
                <form method="POST">
                    <button type="submit" name="eliminar_todas_leidas" class="btn-global btn-eliminar">
                        🗑️ Eliminar leídas
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Lista de notificaciones -->
        <?php if ($notificaciones && $notificaciones->num_rows > 0): ?>
            <div class="notificaciones-lista">
                <?php while($notif = $notificaciones->fetch_assoc()): ?>
                    <div class="notificacion-item <?php echo $notif['leida'] ? 'leida' : 'no-leida'; ?>">
                        <div class="notificacion-header">
                            <div class="notificacion-mensaje">
                                <?php echo $notif['mensaje']; ?>
                            </div>
                            <div class="notificacion-info">
                                <div class="notificacion-fecha">
                                    <?php echo date('d/m/Y H:i', strtotime($notif['fecha_creacion'])); ?>
                                </div>
                                <?php if ($notif['nombre_estatus']): ?>
                                    <div class="notificacion-estatus">
                                        <?php echo $notif['nombre_estatus']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="notificacion-actions">
                            <?php if (!$notif['leida']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="id_notificacion" value="<?php echo $notif['id_notificacion']; ?>">
                                    <button type="submit" name="marcar_leida" class="btn-accion btn-leida">
                                        ✅ Marcar como leída
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <a href="misCitas.php" class="btn-accion">
                                📅 Ver Mis Citas
                            </a>
                            
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id_notificacion" value="<?php echo $notif['id_notificacion']; ?>">
                                <button type="submit" name="eliminar_notificacion" class="btn-accion btn-eliminar-notif">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>📭 No hay notificaciones</h3>
                <p>No tienes notificaciones pendientes.</p>
                <a href="misCitas.php" class="btn-accion" style="margin-top: 20px; display: inline-block; padding: 10px 20px;">
                    📋 Ver Mis Citas
                </a>
            </div>
        <?php endif; ?>
    </div>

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

<?php $conexion->close(); ?>