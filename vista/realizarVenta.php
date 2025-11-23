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

// Asumimos que la recepcionista está logueada
$id_empleado_recepcionista = "EMP-250004";

// Procesar la venta
if (isset($_POST['finalizar_venta'])) {
    $id_cliente = $_POST['id_cliente'] ?? null;
    $productos = $_POST['productos'];
    $cantidades = $_POST['cantidades'];
    
    // Generar folio único
    $folio = "VTA-" . date('Ymd') . "-" . rand(1000, 9999);
    
    // Calcular total
    $total = 0;
    $detalles_venta = [];
    
    for ($i = 0; $i < count($productos); $i++) {
        if (!empty($productos[$i]) && !empty($cantidades[$i]) && $cantidades[$i] > 0) {
            $producto_info = $conexion->query("SELECT precio, stock, nombre FROM productos WHERE id_producto = '{$productos[$i]}'");
            if ($producto_info && $producto_info->num_rows > 0) {
                $producto = $producto_info->fetch_assoc();
                $subtotal = $producto['precio'] * $cantidades[$i];
                $total += $subtotal;
                
                $detalles_venta[] = [
                    'id_producto' => $productos[$i],
                    'nombre' => $producto['nombre'],
                    'cantidad' => $cantidades[$i],
                    'precio_unitario' => $producto['precio'],
                    'subtotal' => $subtotal
                ];
                
                // Actualizar stock
                $nuevo_stock = $producto['stock'] - $cantidades[$i];
                $conexion->query("UPDATE productos SET stock = $nuevo_stock WHERE id_producto = '{$productos[$i]}'");
            }
        }
    }
    
    if ($total > 0) {
        // Insertar venta (primero necesitamos crear la tabla ventas si no existe)
        $sql_venta = "INSERT INTO ventas (folio, id_cliente, id_empleado, total) 
                     VALUES ('$folio', " . ($id_cliente ? "'$id_cliente'" : "NULL") . ", '$id_empleado_recepcionista', $total)";
        
        if ($conexion->query($sql_venta) === TRUE) {
            $id_venta = $conexion->insert_id;
            
            // Insertar detalles (también necesitamos la tabla detalle_ventas)
            foreach ($detalles_venta as $detalle) {
                $sql_detalle = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                               VALUES ($id_venta, '{$detalle['id_producto']}', {$detalle['cantidad']}, 
                                       {$detalle['precio_unitario']}, {$detalle['subtotal']})";
                $conexion->query($sql_detalle);
            }
            
            $mensaje_exito = "
            <div style='
                background: #d4edda;
                border: 2px solid #c3e6cb;
                padding: 15px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
                color: #155724;
            '>
                ✅ Venta registrada exitosamente - Folio: <strong>$folio</strong> - Total: <strong>$" . number_format($total, 2) . "</strong>
            </div>
            ";
        } else {
            $mensaje_error = "
            <div style='
                background: #f8d7da;
                border: 2px solid #f5c6cb;
                padding: 15px;
                margin: 20px;
                text-align: center;
                font-family: Arial, sans-serif;
                color: #721c24;
            '>
                ❌ Error al registrar la venta: " . $conexion->error . "
            </div>
            ";
        }
    }
}

// Obtener productos y clientes
$productos = $conexion->query("SELECT id_producto, nombre, precio, stock FROM productos WHERE activo = 1 AND stock > 0 ORDER BY id_producto");
$clientes = $conexion->query("SELECT id_cliente, CONCAT(nombre, ' ', apellido_Pat, ' ', apellido_Mat) as nombre_completo FROM clientes ORDER BY nombre");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Venta - Supreme Vet Care</title>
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

        .formulario-venta {
            background: white;
            padding: 30px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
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

        .btn-agregar {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-agregar:hover {
            background: #218838;
        }

        .btn-eliminar {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .btn-eliminar:hover {
            background: #c82333;
        }

        .btn-finalizar {
            background: #3674B5;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        .btn-finalizar:hover {
            background: #2a5d94;
        }

        .total-venta {
            background: #e7f3ff;
            padding: 20px;
            text-align: right;
            font-size: 1.3rem;
            font-weight: 600;
            color: #3674B5;
            margin-top: 20px;
            border: 2px solid #b3d9ff;
        }

        .producto-id {
            font-weight: bold;
            color: #3674B5;
        }

        .busqueda-rapida {
            background: #f8f9fa;
            padding: 15px;
            border: 2px solid #e1e5ee;
            margin-bottom: 20px;
        }

        .busqueda-rapida input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            .form-row {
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
            <h1>Gestión Veterinaria</h1>
        </div>
    </header>

    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="barra-navegacion">
        <ul>
            <li><a href="perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="consultarVentas.php"><i class="fas fa-list"></i> Ver Ventas</a></li>
            <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <div class="contenido-principal">
        <div class="titulo-seccion">
            <h1>🛒 Realizar Venta</h1>
            <p>Seleccione productos por su ID - Stock disponible en tiempo real</p>
        </div>
        
        <?php 
        if (isset($mensaje_exito)) echo $mensaje_exito;
        if (isset($mensaje_error)) echo $mensaje_error;
        ?>
        
        <div class="formulario-venta">
            <form method="POST" action="" id="formVenta">
                <div class="form-group">
                    <label for="id_cliente">Cliente (Opcional)</label>
                    <select name="id_cliente" id="id_cliente" class="form-control">
                        <option value="">Venta general (sin cliente específico)</option>
                        <?php while($cliente = $clientes->fetch_assoc()): ?>
                            <option value="<?php echo $cliente['id_cliente']; ?>">
                                <?php echo $cliente['nombre_completo']; ?> (<?php echo $cliente['id_cliente']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Productos a vender</label>
                    
                    <!-- Búsqueda rápida por ID -->
                    <div class="busqueda-rapida">
                        <input type="text" id="buscarProducto" placeholder="🔍 Buscar producto por ID (ej: PRO-25001)" 
                               onkeyup="filtrarProductos()">
                    </div>
                    
                    <div id="productos-container">
                        <div class="form-row producto-fila">
                            <div class="form-group">
                                <select name="productos[]" class="form-control select-producto" required onchange="actualizarPrecio(this)">
                                    <option value="">Seleccione un producto por ID</option>
                                    <?php while($producto = $productos->fetch_assoc()): ?>
                                        <option value="<?php echo $producto['id_producto']; ?>" 
                                                data-precio="<?php echo $producto['precio']; ?>"
                                                data-stock="<?php echo $producto['stock']; ?>"
                                                data-nombre="<?php echo $producto['nombre']; ?>">
                                            <span class="producto-id"><?php echo $producto['id_producto']; ?></span> - 
                                            <?php echo $producto['nombre']; ?> - 
                                            $<?php echo number_format($producto['precio'], 2); ?> - 
                                            Stock: <?php echo $producto['stock']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="form-row">
                                    <div class="form-group">
                                        <input type="number" name="cantidades[]" class="form-control input-cantidad" 
                                               placeholder="Cantidad" min="1" required onchange="calcularSubtotal(this)"
                                               oninput="validarStock(this)">
                                        <small class="stock-info" style="display: none; color: #666; font-size: 0.8rem;"></small>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control input-precio" placeholder="Precio unitario" readonly>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control input-subtotal" placeholder="Subtotal" readonly>
                                    </div>
                                    <div class="form-group">
                                        <button type="button" class="btn-eliminar" onclick="eliminarFila(this)">❌ Eliminar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn-agregar" onclick="agregarFila()">
                        ➕ Agregar otro producto
                    </button>
                </div>

                <div class="total-venta">
                    Total: $<span id="total-venta">0.00</span>
                </div>

                <button type="submit" name="finalizar_venta" class="btn-finalizar">
                    💳 Finalizar Venta
                </button>
            </form>
        </div>

        <!-- Lista de productos disponibles -->
        <div class="formulario-venta">
            <h3>📋 Productos Disponibles</h3>
            <div style="max-height: 300px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #3674B5; color: white;">
                            <th style="padding: 10px; text-align: left;">ID Producto</th>
                            <th style="padding: 10px; text-align: left;">Nombre</th>
                            <th style="padding: 10px; text-align: right;">Precio</th>
                            <th style="padding: 10px; text-align: center;">Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $productos->data_seek(0);
                        while($producto = $productos->fetch_assoc()): 
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 8px; font-weight: bold; color: #3674B5;"><?php echo $producto['id_producto']; ?></td>
                            <td style="padding: 8px;"><?php echo $producto['nombre']; ?></td>
                            <td style="padding: 8px; text-align: right;">$<?php echo number_format($producto['precio'], 2); ?></td>
                            <td style="padding: 8px; text-align: center; 
                                color: <?php echo $producto['stock'] > 10 ? '#28a745' : ($producto['stock'] > 0 ? '#ffc107' : '#dc3545'); ?>">
                                <?php echo $producto['stock']; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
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
        function filtrarProductos() {
            const buscar = document.getElementById('buscarProducto').value.toLowerCase();
            const selects = document.querySelectorAll('.select-producto');
            
            selects.forEach(select => {
                const options = select.querySelectorAll('option');
                let found = false;
                
                options.forEach(option => {
                    if (option.value && option.textContent.toLowerCase().includes(buscar)) {
                        option.style.display = '';
                        if (!found && buscar) {
                            select.value = option.value;
                            actualizarPrecio(select);
                            found = true;
                        }
                    } else {
                        option.style.display = 'none';
                    }
                });
            });
        }

        function agregarFila() {
            const container = document.getElementById('productos-container');
            const nuevaFila = document.createElement('div');
            nuevaFila.className = 'form-row producto-fila';
            nuevaFila.innerHTML = `
                <div class="form-group">
                    <select name="productos[]" class="form-control select-producto" required onchange="actualizarPrecio(this)">
                        <option value="">Seleccione un producto por ID</option>
                        <?php 
                        $productos->data_seek(0);
                        while($producto = $productos->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $producto['id_producto']; ?>" 
                                    data-precio="<?php echo $producto['precio']; ?>"
                                    data-stock="<?php echo $producto['stock']; ?>"
                                    data-nombre="<?php echo $producto['nombre']; ?>">
                                <span class="producto-id"><?php echo $producto['id_producto']; ?></span> - 
                                <?php echo $producto['nombre']; ?> - 
                                $<?php echo number_format($producto['precio'], 2); ?> - 
                                Stock: <?php echo $producto['stock']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <div class="form-row">
                        <div class="form-group">
                            <input type="number" name="cantidades[]" class="form-control input-cantidad" 
                                   placeholder="Cantidad" min="1" required onchange="calcularSubtotal(this)"
                                   oninput="validarStock(this)">
                            <small class="stock-info" style="display: none; color: #666; font-size: 0.8rem;"></small>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control input-precio" placeholder="Precio unitario" readonly>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control input-subtotal" placeholder="Subtotal" readonly>
                        </div>
                        <div class="form-group">
                            <button type="button" class="btn-eliminar" onclick="eliminarFila(this)">❌ Eliminar</button>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(nuevaFila);
            
            // Aplicar filtro si hay búsqueda activa
            const buscar = document.getElementById('buscarProducto').value;
            if (buscar) {
                filtrarProductos();
            }
        }

        function eliminarFila(boton) {
            const fila = boton.closest('.producto-fila');
            fila.remove();
            calcularTotal();
        }

        function actualizarPrecio(select) {
            const selectedOption = select.options[select.selectedIndex];
            const precio = selectedOption.getAttribute('data-precio');
            const stock = selectedOption.getAttribute('data-stock');
            const nombre = selectedOption.getAttribute('data-nombre');
            
            const fila = select.closest('.producto-fila');
            const inputPrecio = fila.querySelector('.input-precio');
            const inputCantidad = fila.querySelector('.input-cantidad');
            const stockInfo = fila.querySelector('.stock-info');
            
            inputPrecio.value = '$' + parseFloat(precio).toFixed(2);
            
            // Mostrar información de stock
            stockInfo.textContent = `Stock disponible: ${stock}`;
            stockInfo.style.display = 'block';
            stockInfo.style.color = stock > 10 ? '#28a745' : (stock > 0 ? '#ffc107' : '#dc3545');
            
            // Resetear cantidad y recalcular
            inputCantidad.value = '';
            inputCantidad.max = stock;
            
            const inputSubtotal = fila.querySelector('.input-subtotal');
            inputSubtotal.value = '';
            
            calcularTotal();
        }

        function validarStock(input) {
            const fila = input.closest('.producto-fila');
            const select = fila.querySelector('.select-producto');
            const stock = parseInt(select.options[select.selectedIndex].getAttribute('data-stock'));
            const cantidad = parseInt(input.value);
            
            if (cantidad > stock) {
                input.style.borderColor = '#dc3545';
                input.setCustomValidity('Cantidad excede el stock disponible');
            } else {
                input.style.borderColor = '#28a745';
                input.setCustomValidity('');
            }
        }

        function calcularSubtotal(input) {
            const fila = input.closest('.producto-fila');
            const select = fila.querySelector('.select-producto');
            const precio = select.options[select.selectedIndex].getAttribute('data-precio');
            const cantidad = input.value;
            const subtotal = parseFloat(precio) * parseInt(cantidad);
            
            const inputSubtotal = fila.querySelector('.input-subtotal');
            inputSubtotal.value = '$' + subtotal.toFixed(2);
            
            calcularTotal();
        }

        function calcularTotal() {
            let total = 0;
            const subtotales = document.querySelectorAll('.input-subtotal');
            
            subtotales.forEach(input => {
                if (input.value) {
                    total += parseFloat(input.value.replace('$', ''));
                }
            });
            
            document.getElementById('total-venta').textContent = total.toFixed(2);
        }

        // Inicializar
        calcularTotal();
    </script>
</body>
</html>

<?php $conexion->close(); ?>