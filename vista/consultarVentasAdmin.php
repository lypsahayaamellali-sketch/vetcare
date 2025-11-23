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

// Consulta para ver TODAS las ventas del sistema
$sql = "
    SELECT 
        v.id_venta,
        v.folio,
        v.total,
        v.fecha_venta,
        v.estado,
        c.id_cliente,
        CONCAT(c.nombre, ' ', c.apellido_Pat, ' ', c.apellido_Mat) as nombre_cliente,
        e.id_empleado,
        CONCAT(e.nombre, ' ', e.apellido_Pat) as nombre_empleado,
        e.puesto
    FROM ventas v
    LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
    LEFT JOIN empleados e ON v.id_empleado = e.id_empleado
    ORDER BY v.fecha_venta DESC
";

$ventas = $conexion->query($sql);

// Calcular estadísticas
$total_ventas = $ventas ? $ventas->num_rows : 0;
$ventas_totales = 0;
$ventas_completadas = 0;
$ventas_canceladas = 0;

if ($ventas) {
    $ventas->data_seek(0); // Reiniciar puntero
    while($venta = $ventas->fetch_assoc()) {
        $ventas_totales += $venta['total'];
        if ($venta['estado'] == 'completada') {
            $ventas_completadas++;
        } else {
            $ventas_canceladas++;
        }
    }
    $ventas->data_seek(0); // Reiniciar puntero nuevamente
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Completo de Ventas - Supreme Vet Care</title>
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
            max-width: 1400px;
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

        .estadisticas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .estadistica-card {
            background: white;
            padding: 25px;
            text-align: center;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 4px;
        }

        .estadistica-valor {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .estadistica-total { color: #3674B5; }
        .estadistica-ingresos { color: #28a745; }
        .estadistica-completadas { color: #17a2b8; }
        .estadistica-canceladas { color: #dc3545; }

        .estadistica-label {
            font-size: 1rem;
            color: #666;
            font-weight: 600;
        }

        .filtros-busqueda {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .filtros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e1e5ee;
            font-size: 0.95rem;
            background: #f8f9fa;
        }

        .btn-buscar {
            background: #3674B5;
            color: white;
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-buscar:hover {
            background: #2a5d94;
        }

        .btn-limpiar {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-limpiar:hover {
            background: #5a6268;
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

        .btn-exportar {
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

        .btn-exportar:hover {
            background: #218838;
        }

        .contador-ventas {
            background: #6c757d;
            color: white;
            padding: 8px 16px;
            font-weight: 600;
            border-radius: 4px;
        }

        .ventas-lista {
            background: white;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .venta-item {
            border-bottom: 1px solid #e1e5ee;
            padding: 20px;
            transition: background 0.3s ease;
        }

        .venta-item:hover {
            background: #f8f9fa;
        }

        .venta-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .venta-info h3 {
            color: #3674B5;
            margin-bottom: 5px;
            font-size: 1.3rem;
        }

        .venta-fecha {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d2d2d;
        }

        .venta-total {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
            min-width: 120px;
            border-radius: 4px;
        }

        .venta-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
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

        .btn-detalles {
            background: #3674B5;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            font-weight: 500;
            transition: background 0.3s ease;
            display: inline-block;
            border-radius: 4px;
        }

        .btn-detalles:hover {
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

        .estado-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .estado-completada {
            background: #d4edda;
            color: #155724;
        }

        .estado-cancelada {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .header-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .venta-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .venta-details {
                grid-template-columns: 1fr;
            }
            
            .estadisticas {
                grid-template-columns: 1fr;
            }
            
            .filtros-grid {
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
            <li><a href="perfilAdmin.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="consultarVentasAdmin.php"><i class="fas fa-chart-bar"></i> Ventas</a></li>
            <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <div class="contenido-principal">
        <div class="titulo-seccion">
            <h1>📊 Historial Completo de Ventas</h1>
            <p>Todas las ventas registradas en el sistema</p>
        </div>
        
        <!-- Estadísticas -->
        <div class="estadisticas">
            <div class="estadistica-card">
                <div class="estadistica-valor estadistica-total"><?php echo $total_ventas; ?></div>
                <div class="estadistica-label">Total de Ventas</div>
            </div>
            <div class="estadistica-card">
                <div class="estadistica-valor estadistica-ingresos">$<?php echo number_format($ventas_totales, 2); ?></div>
                <div class="estadistica-label">Ingresos Totales</div>
            </div>
            <div class="estadistica-card">
                <div class="estadistica-valor estadistica-completadas"><?php echo $ventas_completadas; ?></div>
                <div class="estadistica-label">Ventas Completadas</div>
            </div>
            <div class="estadistica-card">
                <div class="estadistica-valor estadistica-canceladas"><?php echo $ventas_canceladas; ?></div>
                <div class="estadistica-label">Ventas Canceladas</div>
            </div>
        </div>
        
        <!-- Filtros de búsqueda -->
        <div class="filtros-busqueda">
            <form method="GET" action="">
                <div class="filtros-grid">
                    <div class="form-group">
                        <label for="fecha_desde">Fecha Desde</label>
                        <input type="date" name="fecha_desde" id="fecha_desde" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="fecha_hasta">Fecha Hasta</label>
                        <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="empleado">Empleado</label>
                        <select name="empleado" id="empleado" class="form-control">
                            <option value="">Todos los empleados</option>
                            <?php
                            $empleados = $conexion->query("SELECT id_empleado, CONCAT(nombre, ' ', apellido_Pat) as nombre FROM empleados ORDER BY nombre");
                            while($emp = $empleados->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $emp['id_empleado']; ?>"><?php echo $emp['nombre']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control">
                            <option value="">Todos los estados</option>
                            <option value="completada">Completada</option>
                            <option value="cancelada">Cancelada</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn-buscar">🔍 Buscar</button>
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn-limpiar" onclick="limpiarFiltros()">🔄 Limpiar</button>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="header-actions">
            <a href="#" class="btn-exportar" onclick="exportarReporte()">
                📊 Exportar Reporte
            </a>
            
            <div class="contador-ventas">
                Ventas totales: <?php echo $total_ventas; ?>
            </div>
        </div>
        
        <?php if ($ventas && $ventas->num_rows > 0): ?>
            <div class="ventas-lista">
                <?php while($venta = $ventas->fetch_assoc()): ?>
                    <div class="venta-item">
                        <div class="venta-header">
                            <div class="venta-info">
                                <h3>Venta <?php echo $venta['folio']; ?></h3>
                                <div class="venta-fecha">
                                    📅 <?php echo date('d/m/Y H:i', strtotime($venta['fecha_venta'])); ?>
                                </div>
                            </div>
                            
                            <div class="venta-total">
                                $<?php echo number_format($venta['total'], 2); ?>
                            </div>
                        </div>
                        
                        <div class="venta-details">
                            <div class="detail-item">
                                <span class="detail-label">👤 Cliente</span>
                                <span class="detail-value">
                                    <?php echo $venta['nombre_cliente'] ?: 'Venta general'; ?>
                                </span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">🧑‍💼 Empleado</span>
                                <span class="detail-value"><?php echo $venta['nombre_empleado']; ?> (<?php echo $venta['puesto']; ?>)</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">📝 Estado</span>
                                <span class="detail-value">
                                    <span class="estado-badge estado-<?php echo $venta['estado']; ?>">
                                        <?php echo ucfirst($venta['estado']); ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 10px; margin-top: 10px;">
                            <a href="detalleVenta.php?id=<?php echo $venta['id_venta']; ?>" class="btn-detalles">
                                📋 Ver Detalles
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>📭 No hay ventas registradas</h3>
                <p>No se han encontrado ventas en el sistema.</p>
                <a href="realizarVenta.php" class="btn-exportar" style="margin-top: 20px; display: inline-block;">
                    🛒 Realizar Primera Venta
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

    <script>
        function limpiarFiltros() {
            document.getElementById('fecha_desde').value = '';
            document.getElementById('fecha_hasta').value = '';
            document.getElementById('empleado').value = '';
            document.getElementById('estado').value = '';
            window.location.href = 'consultarVentasAdmin.php';
        }

        function exportarReporte() {
            alert('📊 Función de exportación en desarrollo\nSe exportará un reporte en Excel con todas las ventas.');
            // En una implementación real, aquí iría la lógica para generar Excel/PDF
        }

        function imprimirTicket(idVenta) {
            window.open(`detalleVenta.php?id=${idVenta}&print=true`, '_blank');
        }

        // Cargar filtros desde URL si existen
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('fecha_desde')) {
                document.getElementById('fecha_desde').value = urlParams.get('fecha_desde');
            }
            if (urlParams.get('fecha_hasta')) {
                document.getElementById('fecha_hasta').value = urlParams.get('fecha_hasta');
            }
            if (urlParams.get('empleado')) {
                document.getElementById('empleado').value = urlParams.get('empleado');
            }
            if (urlParams.get('estado')) {
                document.getElementById('estado').value = urlParams.get('estado');
            }
        });
    </script>
</body>
</html>

<?php $conexion->close(); ?>