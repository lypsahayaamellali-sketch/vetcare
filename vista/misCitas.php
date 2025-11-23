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
// Por ahora, usaremos un veterinario específico para demostración
$id_veterinario = 'EMP-250001'; // Cambia según el veterinario logueado

// Obtener información del veterinario
$veterinario_info = $conexion->query("
    SELECT CONCAT(nombre, ' ', apellido_Pat) as nombre_completo 
    FROM empleados 
    WHERE id_empleado = '$id_veterinario'
");
$veterinario = $veterinario_info->fetch_assoc();

// Obtener solo las citas del veterinario logueado - CORREGIDO: usando solo columnas existentes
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
        m.fecha_nacimiento,
        m.peso,
        s.nombre as nombre_servicio,
        s.precio,
        s.duracion,
        es.id_estatus,
        es.nombre_estatus,
        es.color
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    LEFT JOIN mascotas m ON c.id_mascota = m.id_mascota
    LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
    LEFT JOIN estatus_citas es ON c.id_estatus = es.id_estatus
    WHERE c.id_veterinario = '$id_veterinario'
    ORDER BY c.fecha_cita DESC, c.hora_cita DESC
";

$citas = $conexion->query($sql);

// Contar citas de hoy
$citas_hoy = $conexion->query("
    SELECT COUNT(*) as total 
    FROM citas 
    WHERE id_veterinario = '$id_veterinario' 
    AND fecha_cita = CURDATE()
    AND id_estatus IN (1, 2, 3)  -- Programada, Confirmada, En Proceso
")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Citas - Supreme Vet Care</title>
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
            max-width: 1200px;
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

        .btn-notificaciones {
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

        .btn-notificaciones:hover {
            background: #218838;
        }

        .filtros {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn-filtro {
            background: #e9ecef;
            color: #495057;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-filtro.active {
            background: #3674B5;
            color: white;
        }

        .btn-filtro:hover {
            background: #3674B5;
            color: white;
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

        .cita-item.hoy {
            border-left: 5px solid #28a745;
            background: #f8fff9;
        }

        .cita-item.pasada {
            border-left: 5px solid #6c757d;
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

        .badge-hoy {
            background: #28a745;
            color: white;
            padding: 4px 8px;
            font-size: 0.8rem;
            font-weight: 600;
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

        .btn-accion {
            background: #3674B5;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }

        .btn-accion:hover {
            background: #2a5d94;
        }

        .btn-completar {
            background: #28a745;
        }

        .btn-completar:hover {
            background: #218838;
        }

        .btn-cancelar {
            background: #dc3545;
        }

        .btn-cancelar:hover {
            background: #c82333;
        }

        .btn-iniciar {
            background: #ffc107;
            color: #000;
        }

        .btn-iniciar:hover {
            background: #e0a800;
        }

        .btn-consulta {
            background: #17a2b8;
        }

        .btn-consulta:hover {
            background: #138496;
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

        .info-alergia {
            background: #fff3cd;
            color: #856404;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .header-info {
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
            
            .cita-actions {
                flex-direction: column;
            }
            
            .btn-accion {
                text-align: center;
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
            <h1>📋 Mis Citas</h1>
            <p>Citas asignadas al Dr. <?php echo $veterinario['nombre_completo']; ?></p>
            
            <div class="header-info">
                <div class="info-badge">
                    📅 Total de citas: <?php echo $citas ? $citas->num_rows : 0; ?>
                </div>
                <div class="info-badge">
                    🎯 Citas hoy: <?php echo $citas_hoy; ?>
                </div>
                <a href="notificaciones.php" class="btn-notificaciones">
                    🔔 Ver Notificaciones
                </a>
            </div>
        </div>
        
        <!-- Filtros -->
        <div class="filtros">
            <button class="btn-filtro active" onclick="filtrarCitas('todas')">Todas</button>
            <button class="btn-filtro" onclick="filtrarCitas('hoy')">Hoy</button>
            <button class="btn-filtro" onclick="filtrarCitas('programadas')">Programadas</button>
            <button class="btn-filtro" onclick="filtrarCitas('completadas')">Completadas</button>
        </div>
        
        <?php if ($citas && $citas->num_rows > 0): ?>
            <div class="citas-lista" id="citas-container">
                <?php while($cita = $citas->fetch_assoc()): 
                    $es_hoy = date('Y-m-d') == $cita['fecha_cita'];
                    $es_pasada = date('Y-m-d') > $cita['fecha_cita'];
                    $edad_mascota = calcularEdadMascota($cita['fecha_nacimiento']);
                ?>
                    <div class="cita-item <?php echo $es_hoy ? 'hoy' : ($es_pasada ? 'pasada' : ''); ?>" 
                         data-fecha="<?php echo $cita['fecha_cita']; ?>"
                         data-estatus="<?php echo $cita['id_estatus']; ?>">
                        <div class="cita-header">
                            <div class="cita-info">
                                <h3>Cita #<?php echo $cita['id_cita']; ?></h3>
                                <div class="cita-fecha">
                                    📅 <?php echo date('d/m/Y', strtotime($cita['fecha_cita'])); ?> 
                                    ⏰ <?php echo date('h:i A', strtotime($cita['hora_cita'])); ?> 
                                    ➔ <?php echo date('h:i A', strtotime($cita['hora_fin'])); ?>
                                    <?php if ($es_hoy): ?>
                                        <span class="badge-hoy">HOY</span>
                                    <?php endif; ?>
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
                                    <br>
                                    <small>
                                        <?php echo $edad_mascota; ?> • 
                                        <?php echo $cita['peso']; ?> kg
                                    </small>
                                </span>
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
                            <?php if ($cita['id_estatus'] == 2 || $cita['id_estatus'] == 3): ?>
                                <!-- Botón para abrir la consulta -->
                                <a href="expediente_consulta.php?id_cita=<?php echo $cita['id_cita']; ?>" 
                                   class="btn-accion btn-consulta">
                                    📋 Abrir Consulta
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($cita['id_estatus'] == 1 || $cita['id_estatus'] == 2): ?>
                                <form method="POST" action="actualizar_estatus.php" style="display: inline;">
                                    <input type="hidden" name="id_cita" value="<?php echo $cita['id_cita']; ?>">
                                    <input type="hidden" name="nuevo_estatus" value="3">
                                    <button type="submit" class="btn-accion btn-iniciar">
                                        🏥 Iniciar Consulta
                                    </button>
                                </form>
                                
                                <form method="POST" action="actualizar_estatus.php" style="display: inline;">
                                    <input type="hidden" name="id_cita" value="<?php echo $cita['id_cita']; ?>">
                                    <input type="hidden" name="nuevo_estatus" value="5">
                                    <button type="submit" class="btn-accion btn-cancelar">
                                        ❌ Cancelar Cita
                                    </button>
                                </form>
                            <?php elseif ($cita['id_estatus'] == 3): ?>
                                <form method="POST" action="actualizar_estatus.php" style="display: inline;">
                                    <input type="hidden" name="id_cita" value="<?php echo $cita['id_cita']; ?>">
                                    <input type="hidden" name="nuevo_estatus" value="4">
                                    <button type="submit" class="btn-accion btn-completar">
                                        ✅ Finalizar Consulta
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <?php if ($cita['id_estatus'] == 4): ?>
                                <a href="expediente_consulta.php?id_cita=<?php echo $cita['id_cita']; ?>" 
                                   class="btn-accion" style="background: #6f42c1;">
                                    📄 Ver Expediente
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>📭 No tienes citas asignadas</h3>
                <p>No se han encontrado citas asignadas a tu perfil.</p>
                <a href="agendarCita.php" class="btn-accion" style="margin-top: 20px; display: inline-block; padding: 10px 20px;">
                    📅 Agendar Nueva Cita
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php require "footer.php"; ?>

    <script>
        function filtrarCitas(filtro) {
            const citas = document.querySelectorAll('.cita-item');
            const botones = document.querySelectorAll('.btn-filtro');
            
            // Actualizar botones activos
            botones.forEach(btn => {
                btn.classList.remove('active');
                if (btn.textContent.toLowerCase().includes(filtro)) {
                    btn.classList.add('active');
                }
            });
            
            // Filtrar citas
            citas.forEach(cita => {
                const fecha = cita.getAttribute('data-fecha');
                const estatus = cita.getAttribute('data-estatus');
                const hoy = new Date().toISOString().split('T')[0];
                
                let mostrar = true;
                
                switch(filtro) {
                    case 'hoy':
                        mostrar = fecha === hoy;
                        break;
                    case 'programadas':
                        mostrar = estatus === '1' || estatus === '2' || estatus === '3';
                        break;
                    case 'completadas':
                        mostrar = estatus === '4';
                        break;
                    // 'todas' muestra todo
                }
                
                cita.style.display = mostrar ? 'block' : 'none';
            });
        }

        // Mostrar mensajes de éxito/error si existen
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('exito')) {
                alert('✅ ' + urlParams.get('exito'));
            }
            if (urlParams.has('error')) {
                alert('❌ ' + urlParams.get('error'));
            }
        });
    </script>
</body>
</html>

<?php 
// Función para calcular la edad de la mascota
function calcularEdadMascota($fecha_nacimiento) {
    $nacimiento = new DateTime($fecha_nacimiento);
    $hoy = new DateTime();
    $diferencia = $hoy->diff($nacimiento);
    
    if ($diferencia->y > 0) {
        return $diferencia->y . ' año' . ($diferencia->y > 1 ? 's' : '');
    } elseif ($diferencia->m > 0) {
        return $diferencia->m . ' mes' . ($diferencia->m > 1 ? 'es' : '');
    } else {
        return $diferencia->d . ' día' . ($diferencia->d > 1 ? 's' : '');
    }
}

$conexion->close(); 
?>