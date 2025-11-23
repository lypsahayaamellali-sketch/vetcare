<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Producto - Supreme Vet Care</title>
    <link rel="stylesheet" href="../vista/css/estilos_index.css">
    <link rel="stylesheet" href="../css/estilos_insertar.css">
    <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    <style>
        .form-modificar {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: #f0f8ff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .form-modificar label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #0b3d91;
        }
        
        .form-modificar input, .form-modificar select, .form-modificar textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #5dade2;
            border-radius: 4px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        
        .form-modificar textarea {
            resize: vertical;
            min-height: 80px;
            font-family: Arial, sans-serif;
        }
        
        input[type="submit"] {
            background: #77a9f5ff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        input[type="submit"]:hover {
            background: #4f8fedff;
        }
        
        .mensaje-exito {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            margin: 20px 0;
            border: 1px solid #c3e6cb;
        }

        .contenido {
            padding: 20px;
            min-height: 60vh;
        }

        .campo-info {
            background: #e9ecef;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 10px;
            color: #495057;
            border: 1px solid #ced4da;
        }

        .info-producto {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            border-left: 4px solid #3498db;
        }

        .botones-accion {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancelar {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
        }

        .btn-cancelar:hover {
            background: #5a6268;
            text-decoration: none;
            color: white;
        }
    </style>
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
            <li><a href="../vista/perfilAdmin.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="../vista/iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenido">
        <h1 style="text-align: center; color: #0b3d91; margin-bottom: 20px;">Modificar Producto</h1>
        
        <div class="form-modificar">
            <?php
            // Conexión a la base de datos
            $server = "localhost";
            $user = "root";
            $pass = "";
            $db = "vetcare";

            $conexion = mysqli_connect($server, $user, $pass, $db);

            if (!$conexion) {
                die("Conexión fallida: " . mysqli_connect_error());
            }

            // Verificar si se recibió el ID del producto por GET
            if (isset($_GET['id'])) {
                $id_producto = mysqli_real_escape_string($conexion, $_GET['id']);

                // Si se envió el formulario para actualizar
                if (isset($_POST['actualizar'])) {
                    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
                    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
                    $precio = mysqli_real_escape_string($conexion, $_POST['precio']);
                    $categoria = mysqli_real_escape_string($conexion, $_POST['categoria']);
                    $stock = mysqli_real_escape_string($conexion, $_POST['stock']);

                    $actualizar_info = "UPDATE productos SET
                        nombre = '$nombre',
                        descripcion = '$descripcion',
                        precio = '$precio',
                        categoria = '$categoria',
                        stock = '$stock'
                        WHERE id_producto = '$id_producto'";

                    $continuar = mysqli_query($conexion, $actualizar_info);

                    if ($continuar) {
                        echo "<div class='mensaje-exito'>";
                        echo "<h3>✅ Información actualizada correctamente</h3>";
                        echo "<p>Producto: <strong>$nombre</strong> (ID: $id_producto)</p>";
                        echo "<p>Los cambios se han guardado exitosamente.</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarPro.php' class='btn-cancelar'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Productos";
                        echo "</a>";
                        echo "</center>";
                    } else {
                        echo "<p style='color:red; text-align:center;'>Error al actualizar datos: " . mysqli_error($conexion) . "</p>";
                    }
                }

                // Obtener datos del producto
                $consulta = "SELECT * FROM productos WHERE id_producto = '$id_producto'";
                $resultado = mysqli_query($conexion, $consulta);

                if (mysqli_num_rows($resultado) > 0) {
                    $producto = mysqli_fetch_assoc($resultado);
                    ?>

                    <div class="info-producto">
                        <h3 style="color: #0b3d91; margin-top: 0;">Editando producto: <?php echo htmlspecialchars($producto['id_producto']); ?></h3>
                        <p><strong>Producto actual:</strong> <?php echo htmlspecialchars($producto['nombre']); ?></p>
                    </div>

                    <form method="POST" action="modificarProducto.php?id=<?php echo $id_producto; ?>">
                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id_producto']); ?>">

                        <label>ID Producto:</label>
                        <div class="campo-info"><?php echo htmlspecialchars($producto['id_producto']); ?></div>

                        <label>Nombre del Producto:</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>

                        <label>Categoría:</label>
                        <select name="categoria" required>
                            <option value="Alimentos" <?php echo ($producto['categoria'] == 'Alimentos') ? 'selected' : ''; ?>>Alimentos</option>
                            <option value="Medicamentos" <?php echo ($producto['categoria'] == 'Medicamentos') ? 'selected' : ''; ?>>Medicamentos</option>
                            <option value="Higiene" <?php echo ($producto['categoria'] == 'Higiene') ? 'selected' : ''; ?>>Higiene</option>
                            <option value="Accesorios" <?php echo ($producto['categoria'] == 'Accesorios') ? 'selected' : ''; ?>>Accesorios</option>
                            <option value="Juguetes" <?php echo ($producto['categoria'] == 'Juguetes') ? 'selected' : ''; ?>>Juguetes</option>
                            <option value="Vacunas" <?php echo ($producto['categoria'] == 'Vacunas') ? 'selected' : ''; ?>>Vacunas</option>
                            <option value="Snacks" <?php echo ($producto['categoria'] == 'Snacks') ? 'selected' : ''; ?>>Snacks</option>
                            <option value="Camas" <?php echo ($producto['categoria'] == 'Camas') ? 'selected' : ''; ?>>Camas</option>
                            <option value="Transporte" <?php echo ($producto['categoria'] == 'Transporte') ? 'selected' : ''; ?>>Transporte</option>
                            <option value="Otros" <?php echo ($producto['categoria'] == 'Otros') ? 'selected' : ''; ?>>Otros</option>
                        </select>

                        <label>Precio ($):</label>
                        <input type="number" name="precio" step="0.01" min="0.01" value="<?php echo $producto['precio']; ?>" required>

                        <label>Stock (unidades):</label>
                        <input type="number" name="stock" min="0" value="<?php echo $producto['stock']; ?>" required>

                        <label>Descripción:</label>
                        <textarea name="descripcion" placeholder="Descripción detallada del producto..." rows="4" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>

                        <div class="botones-accion">
                            <input type="submit" name="actualizar" value="Actualizar Producto" style="flex: 2;">
                            <a href="../vista/consultarPro.php" class="btn-cancelar">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </form>

                    <?php
                } else {
                    echo "<p style='color:red; text-align:center;'>Producto no encontrado con el ID '$id_producto'.</p>";
                    echo "<div style='text-align: center; margin-top: 15px;'>";
                    echo "<a href='../vista/consultarPro.php' style='color: #0b3d91; text-decoration: none; font-weight: 600;'>";
                    echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Productos";
                    echo "</a>";
                    echo "</div>";
                }
            } else {
                // Si no se proporcionó ID, mostrar mensaje de error
                echo "<p style='color:red; text-align:center;'>No se ha especificado un producto para modificar.</p>";
                echo "<div style='text-align: center; margin-top: 15px;'>";
                echo "<a href='../vista/consultarPro.php' style='color: #0b3d91; text-decoration: none; font-weight: 600;'>";
                echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Productos";
                echo "</a>";
                echo "</div>";
            }

            mysqli_close($conexion);
            ?>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
 <?php require "../vista/footer.php"; ?>
</body>
</html>