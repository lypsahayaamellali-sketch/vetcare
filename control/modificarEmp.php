<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Empleado - Supreme Vet Care</title>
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
        
        .form-modificar input, .form-modificar select {
            width: 100%;
            padding: 8px;
            border: 1px solid #5dade2;
            border-radius: 4px;
            margin-bottom: 10px;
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

        .info-empleado {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            border-left: 4px solid #3498db;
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
        <h1 style="text-align: center; color: #0b3d91; margin-bottom: 20px;">Modificar Empleado</h1>
        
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

            // Verificar si se recibió el ID del empleado por GET
            if (isset($_GET['id_empleado'])) {
                $id_empleado = mysqli_real_escape_string($conexion, $_GET['id_empleado']);

                // Si se envió el formulario para actualizar
                if (isset($_POST['actualizar'])) {
                    $apellido_Pat = mysqli_real_escape_string($conexion, $_POST['apellido_Pat']);
                    $apellido_Mat = mysqli_real_escape_string($conexion, $_POST['apellido_Mat']);
                    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
                    $puesto = mysqli_real_escape_string($conexion, $_POST['puesto']);
                    $sueldo = mysqli_real_escape_string($conexion, $_POST['sueldo']);
                    $domicilio = mysqli_real_escape_string($conexion, $_POST['domicilio']);
                    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
                    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);

                    $actualizar_info = "UPDATE empleados SET
                        apellido_Pat = '$apellido_Pat',
                        apellido_Mat = '$apellido_Mat',
                        nombre = '$nombre',
                        puesto = '$puesto',
                        sueldo = '$sueldo',
                        domicilio = '$domicilio',
                        correo = '$correo',
                        telefono = '$telefono'
                        WHERE id_empleado = '$id_empleado'";

                    $continuar = mysqli_query($conexion, $actualizar_info);

                    if ($continuar) {
                        echo "<div class='mensaje-exito'>";
                        echo "<h3>Información actualizada correctamente</h3>";
                        echo "<p>Empleado: <strong>$id_empleado</strong></p>";
                        echo "<p>Los cambios se han guardado exitosamente.</p>";
                        echo "</div>";
                    } else {
                        echo "<p style='color:red; text-align:center;'>Error al actualizar datos: " . mysqli_error($conexion) . "</p>";
                    }
                }

                // Obtener datos del empleado
                $consulta = "SELECT * FROM empleados WHERE id_empleado = '$id_empleado'";
                $resultado = mysqli_query($conexion, $consulta);

                if (mysqli_num_rows($resultado) > 0) {
                    $empleado = mysqli_fetch_assoc($resultado);
                    ?>

                    <div class="info-empleado">
                        <h3 style="color: #0b3d91; margin-top: 0;">Editando empleado: <?php echo htmlspecialchars($empleado['id_empleado']); ?></h3>
                        <p><strong>Nombre completo:</strong> <?php echo htmlspecialchars($empleado['nombre'] . ' ' . $empleado['apellido_Pat'] . ' ' . $empleado['apellido_Mat']); ?></p>
                    </div>

                    <form method="POST" action="modificarEmp.php?id_empleado=<?php echo $id_empleado; ?>">
                        <input type="hidden" name="id_empleado" value="<?php echo htmlspecialchars($empleado['id_empleado']); ?>">

                        <label>Apellido Paterno:</label>
                        <input type="text" name="apellido_Pat" value="<?php echo htmlspecialchars($empleado['apellido_Pat']); ?>" required>

                        <label>Apellido Materno:</label>
                        <input type="text" name="apellido_Mat" value="<?php echo htmlspecialchars($empleado['apellido_Mat']); ?>" required>

                        <label>Nombre:</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($empleado['nombre']); ?>" required>

                        <label>Puesto:</label>
                        <select name="puesto" required>
                            <option value="Veterinario" <?php echo ($empleado['puesto'] == 'Veterinario') ? 'selected' : ''; ?>>Veterinario</option>
                            <option value="Gerente" <?php echo ($empleado['puesto'] == 'Gerente') ? 'selected' : ''; ?>>Gerente</option>
                            <option value="Administrador" <?php echo ($empleado['puesto'] == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
                            <option value="Recepcionista" <?php echo ($empleado['puesto'] == 'Recepcionista') ? 'selected' : ''; ?>>Recepcionista</option>
                            <option value="Asistente Veterinario" <?php echo ($empleado['puesto'] == 'Asistente Veterinario') ? 'selected' : ''; ?>>Asistente Veterinario</option>
                        </select>

                        <label>Sueldo:</label>
                        <input type="number" name="sueldo" step="0.01" value="<?php echo $empleado['sueldo']; ?>" required>

                        <label>Domicilio:</label>
                        <input type="text" name="domicilio" value="<?php echo htmlspecialchars($empleado['domicilio']); ?>" required>

                        <label>Correo electrónico:</label>
                        <input type="email" name="correo" value="<?php echo htmlspecialchars($empleado['correo']); ?>" required>

                        <label>Teléfono:</label>
                        <input type="tel" name="telefono" pattern="[0-9]{10}" value="<?php echo htmlspecialchars($empleado['telefono']); ?>" required>

                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <input type="submit" name="actualizar" value="Actualizar Empleado" style="flex: 1;">
                            <a href="../vista/consultarEmp.php" style="flex: 1; display: inline-block; text-align: center; padding: 10px 20px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </form>

                    <?php
                } else {
                    echo "<p style='color:red; text-align:center;'>Empleado no encontrado con el ID '$id_empleado'.</p>";
                    echo "<div style='text-align: center; margin-top: 15px;'>";
                    echo "<a href='../vista/consultarEmp.php' style='color: #0b3d91; text-decoration: none; font-weight: 600;'>";
                    echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Empleados";
                    echo "</a>";
                    echo "</div>";
                }
            } else {
                // Si no se proporcionó ID, redirigir a la lista de empleados
                echo "<p style='color:red; text-align:center;'>No se ha especificado un empleado para modificar.</p>";
                echo "<div style='text-align: center; margin-top: 15px;'>";
                echo "<a href='../vista/consultarEmp.php' style='color: #0b3d91; text-decoration: none; font-weight: 600;'>";
                echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Empleados";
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