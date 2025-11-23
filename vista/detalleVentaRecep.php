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

// Obtener ID de la venta desde la URL
$id_venta = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_venta <= 0) {
    die("
        <div style='
            background: #fff3cd;
            border: 2px solid #ffeaa7;
            padding: 20px;
            margin: 20px;
            text-align: center;
            font-family: Arial, sans-serif;
            color: #856404;
        '>
            <h3>⚠️ Venta no especificada</h3>
            <p>No se ha proporcionado un ID de venta válido.</p>
            <a href='consultarVentas.php' style='
                background: #ffc107;
                color: #856404;
                padding: 10px 20px;
                text-decoration: none;
                font-weight: 600;
                display: inline-block;
                margin-top: 10px;
            '>Volver al historial</a>
        </div>
    ");
}

// Obtener información de la venta
$sql_venta = "
    SELECT 
        v.id_venta,
        v.folio,
        v.total,
        v.fecha_venta,
        v.estado,
        c.id_cliente,
        CONCAT(c.nombre, ' ', c.apellido_Pat, ' ', c.apellido_Mat) as nombre_cliente,
        c.correo,
        c.whatsapp,
        e.id_empleado,
        CONCAT(e.nombre, ' ', e.apellido_Pat) as nombre_empleado,
        e.puesto
    FROM ventas v
    LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
    LEFT JOIN empleados e ON v.id_empleado = e.id_empleado
    WHERE v.id_venta = $id_venta
";

$venta_result = $conexion->query($sql_venta);

if (!$venta_result || $venta_result->num_rows === 0) {
    die("
        <div style='
            background: #f8d7da;
            border: 2px solid #f5c6cb;
            padding: 20px;
            margin: 20px;
            text-align: center;
            font-family: Arial, sans-serif;
            color: #721c24;
        '>
            <h3>❌ Venta no encontrada</h3>
            <p>La venta solicitada no existe en el sistema.</p>
            <a href='consultarVentas.php' style='
                background: #dc3545;
                color: white;
                padding: 10px 20px;
                text-decoration: none;
                font-weight: 600;
                display: inline-block;
                margin-top: 10px;
            '>Volver al historial</a>
        </div>
    ");
}

$venta = $venta_result->fetch_assoc();

// Obtener detalles de la venta
$sql_detalles = "
    SELECT 
        dv.cantidad,
        dv.precio_unitario,
        dv.subtotal,
        p.id_producto,
        p.nombre as nombre_producto,
        p.descripcion,
        p.categoria
    FROM detalle_ventas dv
    LEFT JOIN productos p ON dv.id_producto = p.id_producto
    WHERE dv.id_venta = $id_venta
    ORDER BY dv.id_detalle
";

$detalles = $conexion->query($sql_detalles);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Venta - Supreme Vet Care</title>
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

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
            padding: 0 10px;
        }

        .btn-volver {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s ease;
        }

        .btn-volver:hover {
            background: #5a6268;
        }

        .btn-imprimir {
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-imprimir:hover {
            background: #218838;
        }

        .info-venta {
            background: white;
            padding: 30px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .info-label {
            font-size: 0.85rem;
            color: #666;
            font-weight: 600;
        }

        .info-value {
            font-size: 1rem;
            color: #2d2d2d;
            font-weight: 500;
        }

        .total-venta {
            background: #e7f3ff;
            padding: 20px;
            text-align: right;
            font-size: 1.5rem;
            font-weight: 600;
            color: #3674B5;
            border: 2px solid #b3d9ff;
        }

        .tabla-detalles {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .tabla-detalles th,
        .tabla-detalles td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e1e5ee;
        }

        .tabla-detalles th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #3674B5;
        }

        .tabla-detalles tr:hover {
            background: #f8f9fa;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge-estado {
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.85rem;
            color: white;
        }

        .estado-completada {
            background: #28a745;
        }

        .estado-cancelada {
            background: #dc3545;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            background: white;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .tabla-detalles {
                font-size: 0.9rem;
            }
            
            .tabla-detalles th,
            .tabla-detalles td {
                padding: 10px 8px;
            }
            
            .contenido-principal {
                padding: 10px;
            }
        }

        @media print {
            .header-actions,
            .barra-navegacion,
            .encabezado,
            footer {
                display: none !important;
            }
            
            body {
                background: white;
            }
            
            .contenido-principal {
                padding: 0;
                margin: 0;
            }
            
            .info-venta,
            .tabla-detalles {
                box-shadow: none;
                border: 1px solid #ddd;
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
            <h1>🧾 Detalle de Venta</h1>
            <p>Información completa de la venta <?php echo $venta['folio']; ?></p>
        </div>
            
            <button onclick="window.print()" class="btn-imprimir">
                🖨️ Imprimir Ticket
            </button>
        </div>
        
        <div class="info-venta">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">📋 Folio de Venta</span>
                    <span class="info-value"><?php echo $venta['folio']; ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">📅 Fecha y Hora</span>
                    <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($venta['fecha_venta'])); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">👤 Cliente</span>
                    <span class="info-value">
                        <?php echo $venta['nombre_cliente'] ?: 'Venta general'; ?>
                    </span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">🧑‍💼 Empleado</span>
                    <span class="info-value"><?php echo $venta['nombre_empleado']; ?> (<?php echo $venta['puesto']; ?>)</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">📝 Estado</span>
                    <span class="info-value">
                        <span class="badge-estado estado-<?php echo $venta['estado']; ?>">
                            <?php echo ucfirst($venta['estado']); ?>
                        </span>
                    </span>
                </div>
                
                <?php if ($venta['nombre_cliente']): ?>
                <div class="info-item">
                    <span class="info-label">📧 Correo</span>
                    <span class="info-value"><?php echo $venta['correo']; ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">📱 WhatsApp</span>
                    <span class="info-value"><?php echo $venta['whatsapp']; ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="total-venta">
                Total de la Venta: $<?php echo number_format($venta['total'], 2); ?>
            </div>
        </div>
        
        <?php if ($detalles && $detalles->num_rows > 0): ?>
            <table class="tabla-detalles">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-right">Precio Unitario</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $contador = 1;
                    while($detalle = $detalles->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $contador++; ?></td>
                            <td>
                                <strong><?php echo $detalle['nombre_producto']; ?></strong>
                                <?php if ($detalle['descripcion']): ?>
                                    <br><small style="color: #666;"><?php echo $detalle['descripcion']; ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $detalle['categoria']; ?></td>
                            <td class="text-center"><?php echo $detalle['cantidad']; ?></td>
                            <td class="text-right">$<?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                            <td class="text-right">$<?php echo number_format($detalle['subtotal'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right" style="font-weight: 600; border-top: 2px solid #3674B5;">Total:</td>
                        <td class="text-right" style="font-weight: 600; border-top: 2px solid #3674B5;">
                            $<?php echo number_format($venta['total'], 2); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <h3>📭 No hay productos en esta venta</h3>
                <p>No se encontraron productos registrados para esta venta.</p>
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
        // Función para formatear números con separadores de miles
        function formatNumber(number) {
            return new Intl.NumberFormat('es-MX', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(number);
        }
    </script>
</body>
</html>

<?php $conexion->close(); ?>