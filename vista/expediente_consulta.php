<?php
session_start();
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "vetcare";

// Conexión
$conexion = new mysqli($server, $user, $pass, $db);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener ID de la cita
$id_cita = $_GET['id_cita'] ?? null;
if (!$id_cita) {
    die("Cita no especificada");
}

// Primero, verificar la estructura de la tabla
$estructura_sql = "SHOW COLUMNS FROM citas";
$estructura_result = $conexion->query($estructura_sql);
$columnas_existentes = [];
while ($columna = $estructura_result->fetch_assoc()) {
    $columnas_existentes[] = $columna['Field'];
}

// Construir la consulta dinámicamente basada en las columnas existentes
$campos_select = "
    c.id_cita, c.id_cliente, c.id_mascota, c.id_veterinario, c.id_servicio, c.id_estatus,
    c.fecha_cita, c.hora_cita, c.hora_fin, c.notas, c.fecha_registro
";

// Agregar columnas adicionales si existen
if (in_array('diagnostico', $columnas_existentes)) {
    $campos_select .= ", c.diagnostico";
}
if (in_array('tratamiento', $columnas_existentes)) {
    $campos_select .= ", c.tratamiento";
}
if (in_array('medicamentos', $columnas_existentes)) {
    $campos_select .= ", c.medicamentos";
}
if (in_array('proxima_cita', $columnas_existentes)) {
    $campos_select .= ", c.proxima_cita";
}

// Obtener información completa de la cita
$sql_cita = "
    SELECT 
        $campos_select,
        cl.id_cliente,
        CONCAT(cl.nombre, ' ', cl.apellido_Pat, ' ', cl.apellido_Mat) as nombre_cliente,
        cl.whatsapp as telefono,
        cl.correo as email,
        cl.domicilio as direccion,
        m.id_mascota,
        m.nombre as nombre_mascota,
        m.especie,
        m.raza,
        m.fecha_nacimiento,
        m.peso,
        s.nombre as nombre_servicio,
        s.precio,
        s.descripcion as descripcion_servicio,
        es.nombre_estatus
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    LEFT JOIN mascotas m ON c.id_mascota = m.id_mascota
    LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
    LEFT JOIN estatus_citas es ON c.id_estatus = es.id_estatus
    WHERE c.id_cita = '$id_cita'
";

$resultado = $conexion->query($sql_cita);
if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}

$cita = $resultado->fetch_assoc();
if (!$cita) {
    die("Cita no encontrada");
}

// Obtener productos médicos de la base de datos
$productos_sql = "
    SELECT id_producto, nombre, descripcion, precio, categoria
    FROM productos 
    WHERE categoria IN ('Medicamentos', 'Suplementos', 'Salud')
    AND activo = 1
    ORDER BY categoria, nombre
";
$productos = $conexion->query($productos_sql);

// Obtener historial médico de la mascota
$historial_sql = "
    SELECT 
        c.fecha_cita,
        c.hora_cita,
        s.nombre as servicio,
        c.notas
        " . (in_array('diagnostico', $columnas_existentes) ? ", c.diagnostico" : "") . "
        " . (in_array('tratamiento', $columnas_existentes) ? ", c.tratamiento" : "") . "
        " . (in_array('medicamentos', $columnas_existentes) ? ", c.medicamentos" : "") . ",
        es.nombre_estatus
    FROM citas c
    LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
    LEFT JOIN estatus_citas es ON c.id_estatus = es.id_estatus
    WHERE c.id_mascota = '{$cita['id_mascota']}'
    AND c.id_estatus = 4
    AND c.id_cita != '$id_cita'
    ORDER BY c.fecha_cita DESC, c.hora_cita DESC
    LIMIT 10
";

$historial = $conexion->query($historial_sql);

// Procesar formulario de consulta
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $diagnostico = $conexion->real_escape_string($_POST['diagnostico'] ?? '');
    $tratamiento = $conexion->real_escape_string($_POST['tratamiento'] ?? '');
    
    // Procesar medicamentos seleccionados
    $medicamentos_data = [];
    if (isset($_POST['medicamento_id']) && is_array($_POST['medicamento_id'])) {
        foreach ($_POST['medicamento_id'] as $index => $medicamento_id) {
            if (!empty($medicamento_id) && !empty($_POST['dosis'][$index])) {
                $medicamentos_data[] = [
                    'id' => $medicamento_id,
                    'nombre' => $_POST['medicamento_nombre'][$index],
                    'dosis' => $_POST['dosis'][$index],
                    'frecuencia' => $_POST['frecuencia'][$index],
                    'duracion' => $_POST['duracion'][$index]
                ];
            }
        }
    }
    
    $medicamentos_json = $conexion->real_escape_string(json_encode($medicamentos_data, JSON_UNESCAPED_UNICODE));
    $proxima_cita = $_POST['proxima_cita'] ?? '';
    
    // Construir la consulta UPDATE dinámicamente
    $update_campos = "id_estatus = 4";
    
    if (in_array('diagnostico', $columnas_existentes)) {
        $update_campos .= ", diagnostico = '$diagnostico'";
    }
    
    if (in_array('tratamiento', $columnas_existentes)) {
        $update_campos .= ", tratamiento = '$tratamiento'";
    }
    
    if (in_array('medicamentos', $columnas_existentes)) {
        $update_campos .= ", medicamentos = '$medicamentos_json'";
    }
    
    if (in_array('proxima_cita', $columnas_existentes) && $proxima_cita) {
        $update_campos .= ", proxima_cita = '$proxima_cita'";
    }
    
    $update_sql = "UPDATE citas SET $update_campos WHERE id_cita = '$id_cita'";
    
    if ($conexion->query($update_sql)) {
        $mensaje_exito = "✅ Consulta guardada exitosamente";
        // Recargar los datos de la cita
        $cita = $conexion->query($sql_cita)->fetch_assoc();
    } else {
        $mensaje_error = "❌ Error al guardar la consulta: " . $conexion->error;
    }
}

// Función para calcular edad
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

// Decodificar medicamentos si ya existen
$medicamentos_prescritos = [];
if (!empty($cita['medicamentos']) && in_array('medicamentos', $columnas_existentes)) {
    $medicamentos_prescritos = json_decode($cita['medicamentos'], true);
    if (!is_array($medicamentos_prescritos)) {
        $medicamentos_prescritos = [];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expediente - Supreme Vet Care</title>
    <link rel="stylesheet" href="css/busquedaeliminar.css">
    <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    <style>
        /* [Mantener todos los estilos CSS anteriores igual] */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f8f9fa;
            min-height: 100vh;
        }

        .contenido-principal {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-consulta {
            background: #3674B5;
            color: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .info-card h3 {
            color: #3674B5;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
        }

        .info-value {
            color: #6c757d;
            text-align: right;
        }

        .formulario-consulta {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3674B5;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn-guardar {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-guardar:hover {
            background: #218838;
        }

        .btn-volver {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-right: 15px;
        }

        .btn-volver:hover {
            background: #5a6268;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: 600;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .historial-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .historial-item {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }

        .historial-item:last-child {
            border-bottom: none;
        }

        .historial-fecha {
            font-weight: 600;
            color: #3674B5;
        }

        .historial-servicio {
            color: #495057;
            font-weight: 500;
        }

        .estatus-badge {
            display: inline-block;
            padding: 5px 10px;
            background: <?php echo $cita['id_estatus'] == 4 ? '#28a745' : '#ffc107'; ?>;
            color: white;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .acciones-superiores {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Estilos para medicamentos */
        .medicamento-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
        }

        .medicamento-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .medicamento-campos {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 10px;
        }

        .btn-agregar-medicamento {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        .btn-eliminar-medicamento {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .medicamento-prescrito {
            background: #e8f5e8;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
        }

        .servicio-info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #3674B5;
        }

        @media (max-width: 768px) {
            .medicamento-campos {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- ENCABEZADO -->
    <header class="encabezado">
        <div class="contenedor-logo">
            <img src="imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
            <h1>Expediente de Consulta</h1>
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
        <div class="acciones-superiores">
            <a href="misCitas.php" class="btn-volver">
                ← Volver a Mis Citas
            </a>
            <div class="estatus-badge">
                Estatus: <?php echo $cita['nombre_estatus']; ?>
            </div>
        </div>

        <div class="header-consulta">
            <h1>📋 Expediente de Consulta - Cita #<?php echo $cita['id_cita']; ?></h1>
            <p>Paciente: <?php echo $cita['nombre_mascota']; ?> | Propietario: <?php echo $cita['nombre_cliente']; ?></p>
        </div>

        <?php if (isset($mensaje_exito)): ?>
            <div class="alert alert-success"><?php echo $mensaje_exito; ?></div>
        <?php endif; ?>

        <?php if (isset($mensaje_error)): ?>
            <div class="alert alert-error"><?php echo $mensaje_error; ?></div>
        <?php endif; ?>

        <!-- Información del servicio -->
        <div class="servicio-info">
            <h3>💼 Servicio Contratado</h3>
            <div class="info-item">
                <span class="info-label">Servicio:</span>
                <span class="info-value"><?php echo $cita['nombre_servicio']; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Precio:</span>
                <span class="info-value">$<?php echo $cita['precio']; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Descripción:</span>
                <span class="info-value"><?php echo $cita['descripcion_servicio']; ?></span>
            </div>
            <?php if (!empty($cita['notas'])): ?>
            <div class="info-item">
                <span class="info-label">Notas adicionales:</span>
                <span class="info-value"><?php echo $cita['notas']; ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Información de la mascota y cliente -->
        <div class="info-grid">
            <div class="info-card">
                <h3>🐾 Información de la Mascota</h3>
                <div class="info-item">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value"><?php echo $cita['nombre_mascota']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Especie/Raza:</span>
                    <span class="info-value"><?php echo $cita['especie']; ?> - <?php echo $cita['raza']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha Nacimiento:</span>
                    <span class="info-value"><?php echo date('d/m/Y', strtotime($cita['fecha_nacimiento'])); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Edad:</span>
                    <span class="info-value"><?php echo calcularEdadMascota($cita['fecha_nacimiento']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Peso:</span>
                    <span class="info-value"><?php echo $cita['peso']; ?> kg</span>
                </div>
            </div>

            <div class="info-card">
                <h3>👤 Información del Propietario</h3>
                <div class="info-item">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value"><?php echo $cita['nombre_cliente']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">WhatsApp:</span>
                    <span class="info-value"><?php echo $cita['telefono']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo $cita['email']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Dirección:</span>
                    <span class="info-value"><?php echo $cita['direccion']; ?></span>
                </div>
            </div>
        </div>

        <!-- Formulario de consulta y receta -->
        <?php if ($cita['id_estatus'] != 4): ?>
        <form method="POST" class="formulario-consulta" id="form-consulta">
            <h3 style="color: #3674B5; margin-bottom: 20px;">📝 Formulario de Consulta Médica</h3>
            
            <?php if (in_array('diagnostico', $columnas_existentes)): ?>
            <div class="form-group">
                <label for="diagnostico">🩺 Diagnóstico:</label>
                <textarea name="diagnostico" id="diagnostico" class="form-control" 
                          placeholder="Describa el diagnóstico encontrado en la consulta..."><?php echo $cita['diagnostico'] ?? ''; ?></textarea>
            </div>
            <?php endif; ?>

            <?php if (in_array('tratamiento', $columnas_existentes)): ?>
            <div class="form-group">
                <label for="tratamiento">💊 Tratamiento y Recomendaciones:</label>
                <textarea name="tratamiento" id="tratamiento" class="form-control" 
                          placeholder="Indique el tratamiento general, recomendaciones y cuidados..."><?php echo $cita['tratamiento'] ?? ''; ?></textarea>
            </div>
            <?php endif; ?>

            <?php if (in_array('medicamentos', $columnas_existentes)): ?>
            <div class="form-group">
                <label>💊 Medicamentos y Productos Recetados:</label>
                <button type="button" class="btn-agregar-medicamento" onclick="agregarMedicamento()">
                    ➕ Agregar Producto
                </button>
                
                <div id="medicamentos-container">
                    <!-- Los medicamentos se agregarán aquí dinámicamente -->
                </div>
            </div>
            <?php endif; ?>

            <?php if (in_array('proxima_cita', $columnas_existentes)): ?>
            <div class="form-group">
                <label for="proxima_cita">📅 Próxima Cita (opcional):</label>
                <input type="date" name="proxima_cita" id="proxima_cita" class="form-control" 
                       value="<?php echo $cita['proxima_cita'] ?? ''; ?>" min="<?php echo date('Y-m-d'); ?>">
            </div>
            <?php endif; ?>

            <button type="submit" class="btn-guardar">
                💾 Guardar Expediente y Completar Cita
            </button>
        </form>
        <?php else: ?>
        <div class="formulario-consulta">
            <h3 style="color: #3674B5; margin-bottom: 20px;">📝 Consulta Médica Realizada</h3>
            
            <?php if (in_array('diagnostico', $columnas_existentes) && !empty($cita['diagnostico'])): ?>
            <div class="form-group">
                <label>🩺 Diagnóstico:</label>
                <div class="form-control" style="background: #f8f9fa; min-height: 100px;">
                    <?php echo $cita['diagnostico']; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (in_array('tratamiento', $columnas_existentes) && !empty($cita['tratamiento'])): ?>
            <div class="form-group">
                <label>💊 Tratamiento y Recomendaciones:</label>
                <div class="form-control" style="background: #f8f9fa; min-height: 100px;">
                    <?php echo $cita['tratamiento']; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (in_array('medicamentos', $columnas_existentes) && !empty($medicamentos_prescritos)): ?>
            <div class="form-group">
                <label>💊 Medicamentos y Productos Recetados:</label>
                <?php foreach ($medicamentos_prescritos as $med): ?>
                    <div class="medicamento-prescrito">
                        <strong><?php echo $med['nombre']; ?></strong><br>
                        <strong>Dosis:</strong> <?php echo $med['dosis']; ?><br>
                        <strong>Frecuencia:</strong> <?php echo $med['frecuencia']; ?><br>
                        <strong>Duración:</strong> <?php echo $med['duracion']; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (in_array('proxima_cita', $columnas_existentes) && $cita['proxima_cita']): ?>
            <div class="form-group">
                <label>📅 Próxima Cita:</label>
                <div class="form-control" style="background: #f8f9fa;">
                    <?php echo date('d/m/Y', strtotime($cita['proxima_cita'])); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Historial médico -->
        <div class="historial-card">
            <h3 style="color: #3674B5; margin-bottom: 20px;">📋 Historial Médico Anterior</h3>
            <?php if ($historial && $historial->num_rows > 0): ?>
                <?php while($consulta = $historial->fetch_assoc()): ?>
                    <div class="historial-item">
                        <div class="historial-fecha">
                            📅 <?php echo date('d/m/Y', strtotime($consulta['fecha_cita'])); ?> 
                            ⏰ <?php echo date('h:i A', strtotime($consulta['hora_cita'])); ?>
                        </div>
                        <div class="historial-servicio">Servicio: <?php echo $consulta['servicio']; ?></div>
                        <?php if (isset($consulta['diagnostico']) && $consulta['diagnostico']): ?>
                            <div style="margin-top: 8px;"><strong>Diagnóstico:</strong> <?php echo $consulta['diagnostico']; ?></div>
                        <?php endif; ?>
                        <?php if (isset($consulta['tratamiento']) && $consulta['tratamiento']): ?>
                            <div style="margin-top: 5px;"><strong>Tratamiento:</strong> <?php echo $consulta['tratamiento']; ?></div>
                        <?php endif; ?>
                        <?php if (isset($consulta['notas']) && $consulta['notas']): ?>
                            <div style="margin-top: 5px;"><strong>Notas:</strong> <?php echo $consulta['notas']; ?></div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: #6c757d; padding: 20px;">
                    No hay historial médico previo para esta mascota.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <?php require "footer.php"; ?>

    <script>
        let contadorMedicamentos = 0;

        function agregarMedicamento() {
            contadorMedicamentos++;
            const container = document.getElementById('medicamentos-container');
            
            const medicamentoHTML = `
                <div class="medicamento-item" id="medicamento-${contadorMedicamentos}">
                    <div class="medicamento-header">
                        <strong>Producto ${contadorMedicamentos}</strong>
                        <button type="button" class="btn-eliminar-medicamento" onclick="eliminarMedicamento(${contadorMedicamentos})">
                            ❌ Eliminar
                        </button>
                    </div>
                    <div class="medicamento-campos">
                        <div>
                            <label>Producto:</label>
                            <select name="medicamento_id[]" class="form-control" required onchange="actualizarNombreMedicamento(this, ${contadorMedicamentos})">
                                <option value="">Seleccionar producto</option>
                                <?php 
                                // Reiniciar el puntero del resultado
                                $productos->data_seek(0);
                                while($prod = $productos->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $prod['id_producto']; ?>">
                                        <?php echo $prod['nombre']; ?> (<?php echo $prod['categoria']; ?>) - $<?php echo $prod['precio']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="hidden" name="medicamento_nombre[]" id="medicamento_nombre_${contadorMedicamentos}">
                        </div>
                        <div>
                            <label>Dosis:</label>
                            <input type="text" name="dosis[]" class="form-control" placeholder="Ej: 1 tableta, 5ml, 250mg" required>
                        </div>
                        <div>
                            <label>Frecuencia:</label>
                            <input type="text" name="frecuencia[]" class="form-control" placeholder="Ej: Cada 8 horas, 1 vez al día" required>
                        </div>
                        <div>
                            <label>Duración:</label>
                            <input type="text" name="duracion[]" class="form-control" placeholder="Ej: 7 días, 2 semanas" required>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', medicamentoHTML);
        }

        function eliminarMedicamento(id) {
            const elemento = document.getElementById(`medicamento-${id}`);
            if (elemento) {
                elemento.remove();
            }
        }

        function actualizarNombreMedicamento(select, id) {
            const nombreInput = document.getElementById(`medicamento_nombre_${id}`);
            if (nombreInput && select.selectedIndex > 0) {
                const textoCompleto = select.options[select.selectedIndex].text;
                nombreInput.value = textoCompleto.split(' (')[0]; // Solo el nombre sin categoría
            }
        }

        // Agregar un medicamento automáticamente al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (in_array('medicamentos', $columnas_existentes)): ?>
            agregarMedicamento();
            <?php endif; ?>
        });
    </script>
</body>
</html>

<?php $conexion->close(); ?>