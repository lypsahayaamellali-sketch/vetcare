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

// ========== FUNCIONES DE NOTIFICACIONES ==========
function crearNotificacion($conexion, $id_cita, $id_veterinario, $tipo, $mensaje) {
    $sql = "INSERT INTO notificaciones (id_veterinario, id_cita, tipo, mensaje) 
            VALUES ('$id_veterinario', $id_cita, '$tipo', '$mensaje')";
    return $conexion->query($sql);
}

function crearNotificacionCancelacion($conexion, $id_cita, $id_veterinario, $tipo_cancelacion) {
    $info_cita = $conexion->query("
        SELECT c.fecha_cita, c.hora_cita, cl.nombre as nombre_cliente, 
               m.nombre as nombre_mascota, s.nombre as nombre_servicio
        FROM citas c
        LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
        LEFT JOIN mascotas m ON c.id_mascota = m.id_mascota
        LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
        WHERE c.id_cita = $id_cita
    ");
    
    if ($info_cita && $info_cita->num_rows > 0) {
        $cita = $info_cita->fetch_assoc();
        
        if ($tipo_cancelacion == 'cancelada') {
            $mensaje = "❌ Cita CANCELADA: " . $cita['nombre_mascota'] . " (" . $cita['nombre_cliente'] . ") - " .
                       $cita['nombre_servicio'] . " - " . 
                       date('d/m/Y', strtotime($cita['fecha_cita'])) . " a las " . 
                       date('h:i A', strtotime($cita['hora_cita']));
        } else {
            $mensaje = "🚫 NO ASISTIÓ: " . $cita['nombre_mascota'] . " (" . $cita['nombre_cliente'] . ") - " .
                       $cita['nombre_servicio'] . " - " . 
                       date('d/m/Y', strtotime($cita['fecha_cita'])) . " a las " . 
                       date('h:i A', strtotime($cita['hora_cita']));
        }
        
        return crearNotificacion($conexion, $id_cita, $id_veterinario, 'cancelacion', $mensaje);
    }
    return false;
}
// ========== FIN FUNCIONES NOTIFICACIONES ==========

// Procesar cambio de estatus
if (isset($_POST['cambiar_estatus'])) {
    $id_cita = $_POST['id_cita'];
    $nuevo_estatus = $_POST['nuevo_estatus'];
    
    // Obtener información de la cita antes de actualizar
    $cita_info = $conexion->query("
        SELECT id_veterinario, fecha_cita, hora_cita 
        FROM citas 
        WHERE id_cita = $id_cita
    ");
    $cita_data = $cita_info->fetch_assoc();
    $id_veterinario = $cita_data['id_veterinario'];
    
    $sql = "UPDATE citas SET id_estatus = $nuevo_estatus WHERE id_cita = $id_cita";
    
    if ($conexion->query($sql) === TRUE) {
        // Solo crear notificación para cancelaciones (5) o no asistió (6)
        if ($nuevo_estatus == 5 || $nuevo_estatus == 6) {
            $tipo = ($nuevo_estatus == 5) ? 'cancelada' : 'no_asistio';
            if (crearNotificacionCancelacion($conexion, $id_cita, $id_veterinario, $tipo)) {
                $mensaje = "
                <div style='
                    background: #d4edda;
                    border: 2px solid #c3e6cb;
                    padding: 15px;
                    margin: 20px;
                    text-align: center;
                    font-family: Arial, sans-serif;
                    color: #155724;
                '>
                    ✅ Estatus actualizado correctamente y notificación enviada al veterinario
                </div>
                ";
            } else {
                $mensaje = "
                <div style='
                    background: #fff3cd;
                    border: 2px solid #ffeaa7;
                    padding: 15px;
                    margin: 20px;
                    text-align: center;
                    font-family: Arial, sans-serif;
                    color: #856404;
                '>
                    ⚠️ Estatus actualizado pero error al enviar notificación
                </div>
                ";
            }
        } else {
            $mensaje = "
            <div style='
                background: #d4edda;
                border: 2px solid #c3e6cb;
                padding: 15px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
                color: #155724;
            '>
                ✅ Estatus actualizado correctamente
            </div>
            ";
        }
    } else {
        $mensaje = "
        <div style='
            background: #f8d7da;
            border: 2px solid #f5c6cb;
            padding: 15px;
            margin: 20px;
            text-align: center;
            font-family: Arial, sans-serif;
            color: #721c24;
        '>
            ❌ Error al actualizar estatus: " . $conexion->error . "
        </div>
        ";
    }
}

// Obtener todas las citas con información relacionada
$sql = "
    SELECT 
        c.id_cita,
        c.fecha_cita,
        c.hora_cita,
        c.hora_fin,
        c.notas,
        cl.id_cliente,
        CONCAT(cl.nombre, ' ', cl.apellido_Pat, ' ', cl.apellido_Mat) as nombre_cliente,
        m.nombre as nombre_mascota,
        m.especie,
        m.raza,
        s.nombre as nombre_servicio,
        s.precio,
        s.duracion,
        e.id_empleado,
        CONCAT(e.nombre, ' ', e.apellido_Pat) as nombre_veterinario,
        es.id_estatus,
        es.nombre_estatus,
        es.color
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    LEFT JOIN mascotas m ON c.id_mascota = m.id_mascota
    LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
    LEFT JOIN empleados e ON c.id_veterinario = e.id_empleado
    LEFT JOIN estatus_citas es ON c.id_estatus = es.id_estatus
    ORDER BY c.fecha_cita DESC, c.hora_cita DESC
";

$citas = $conexion->query($sql);

// Obtener solo los estatus que la recepcionista puede usar
$estatus = $conexion->query("
    SELECT id_estatus, nombre_estatus, color 
    FROM estatus_citas 
    WHERE id_estatus IN (2, 5, 6)  -- Solo Confirmada, Cancelada, No Asistió
    ORDER BY id_estatus
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Citas - Supreme Vet Care</title>
    <link rel="stylesheet" href="css/busquedaeliminar.css">
    <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    <style>
        /* Mantener todos los estilos anteriores igual */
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

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
            padding: 0 10px;
        }

        .btn-agendar {
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s ease;
        }

        .btn-agendar:hover {
            background: #218838;
        }

        .contador-citas {
            background: #6c757d;
            color: white;
            padding: 8px 16px;
            font-weight: 600;
        }

        .citas-lista {
            background: white;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .cita-item {
            border-bottom: 1px solid #e1e5ee;
            padding: 20px;
            transition: background 0.3s ease;
        }

        .cita-item:hover {
            background: #f8f9fa;
        }

        .cita-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .cita-info h3 {
            color: #3674B5;
            margin-bottom: 5px;
            font-size: 1.3rem;
        }

        .cita-fecha {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d2d2d;
        }

        .estatus-badge {
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            text-align: center;
            min-width: 120px;
        }

        .cita-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #666;
            font-weight: 600;
        }

        .detail-value {
            font-size: 1rem;
            color: #2d2d2d;
            font-weight: 500;
        }

        .cita-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .form-estatus {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .select-estatus {
            padding: 8px 12px;
            border: 2px solid #e1e5ee;
            background: white;
            color: #2d2d2d;
            font-weight: 500;
        }

        .btn-actualizar {
            background: #3674B5;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .btn-actualizar:hover {
            background: #2a5d94;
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

        @media (max-width: 768px) {
            .header-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .cita-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .cita-details {
                grid-template-columns: 1fr;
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
            <li><a href="perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <div class="contenido-principal">
        <div class="titulo-seccion">
            <h1>📋 Lista de Citas</h1>
            <p>Gestiona y consulta todas las citas programadas</p>
        </div>
        
        <div class="header-actions">
            <a href="agendarCita.php" class="btn-agendar">
                📅 Agendar Nueva Cita
            </a>
            
            <div class="contador-citas">
                Total de citas: <?php echo $citas ? $citas->num_rows : 0; ?>
            </div>
        </div>
        
        <?php if (isset($mensaje)) echo $mensaje; ?>
        
        <?php if ($citas && $citas->num_rows > 0): ?>
            <div class="citas-lista">
                <?php while($cita = $citas->fetch_assoc()): ?>
                    <div class="cita-item">
                        <div class="cita-header">
                            <div class="cita-info">
                                <h3>Cita #<?php echo $cita['id_cita']; ?></h3>
                                <div class="cita-fecha">
                                    📅 <?php echo date('d/m/Y', strtotime($cita['fecha_cita'])); ?> 
                                    ⏰ <?php echo date('h:i A', strtotime($cita['hora_cita'])); ?> 
                                    ➔ <?php echo date('h:i A', strtotime($cita['hora_fin'])); ?>
                                </div>
                            </div>
                            
                            <div class="estatus-badge" style="background: <?php echo $cita['color']; ?>;">
                                <?php echo $cita['nombre_estatus']; ?>
                            </div>
                        </div>
                        
                        <div class="cita-details">
                            <div class="detail-item">
                                <span class="detail-label">👤 Cliente</span>
                                <span class="detail-value"><?php echo $cita['nombre_cliente']; ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">🐾 Mascota</span>
                                <span class="detail-value">
                                    <?php echo $cita['nombre_mascota']; ?> 
                                    (<?php echo $cita['especie']; ?> - <?php echo $cita['raza']; ?>)
                                </span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">🩺 Veterinario</span>
                                <span class="detail-value"><?php echo $cita['nombre_veterinario']; ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">💼 Servicio</span>
                                <span class="detail-value">
                                    <?php echo $cita['nombre_servicio']; ?> 
                                    - $<?php echo $cita['precio']; ?>
                                </span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">⏱️ Duración</span>
                                <span class="detail-value"><?php echo $cita['duracion']; ?></span>
                            </div>
                        </div>
                        
                        <?php if (!empty($cita['notas'])): ?>
                            <div class="detail-item" style="margin-bottom: 15px;">
                                <span class="detail-label">📝 Observaciones</span>
                                <span class="detail-value"><?php echo $cita['notas']; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="cita-actions">
                            <form method="POST" class="form-estatus">
                                <input type="hidden" name="id_cita" value="<?php echo $cita['id_cita']; ?>">
                                <select name="nuevo_estatus" class="select-estatus" required>
                                    <option value="">Cambiar estatus</option>
                                    <?php 
                                    $estatus->data_seek(0); // Reiniciar el puntero
                                    while($est = $estatus->fetch_assoc()): 
                                    ?>
                                        <option value="<?php echo $est['id_estatus']; ?>" 
                                            <?php if ($est['id_estatus'] == $cita['id_estatus']) echo 'selected'; ?>>
                                            <?php echo $est['nombre_estatus']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <button type="submit" name="cambiar_estatus" class="btn-actualizar">
                                    Actualizar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>📭 No hay citas registradas</h3>
                <p>No se han encontrado citas en el sistema.</p>
                <a href="agendarCita.php" class="btn-agendar" style="margin-top: 20px; display: inline-block;">
                    📅 Agendar Primera Cita
                </a>
            </div>
        <?php endif; ?>
    </div>

   <?php require "footer.php"; ?>
</body>
</html>

<?php $conexion->close(); ?>