<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Cliente - Supreme Vet Care</title>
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
            <li><a href="../vista/perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="../vista/iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenido">
        <h1 style="text-align: center; color: #0b3d91; margin-bottom: 20px;">Modificar Cliente</h1>
        
        <div class="form-modificar">
            <?php
            $server = "localhost";
            $user = "root";
            $pass = "";
            $db = "vetcare";

            $conexion = mysqli_connect($server, $user, $pass, $db);

            if (!$conexion) {
                die("Conexión fallida: " . mysqli_connect_error());
            }

            echo "<h2 style='text-align: center; color: #0b3d91;'>Actualización de información del cliente</h2><br>";

            // CAMBIO PRINCIPAL: Usar 'id' en lugar de 'id_cliente'
            if (isset($_GET['id']) || isset($_POST['id_cliente'])) {
                $id_cliente = isset($_GET['id']) ? $_GET['id'] : $_POST['id_cliente'];
                $id_cliente = mysqli_real_escape_string($conexion, $id_cliente);

                // Si se envió el formulario para actualizar
                if (isset($_POST['actualizar'])) {
                    $apellido_Pat = mysqli_real_escape_string($conexion, $_POST['apellido_Pat']);
                    $apellido_Mat = mysqli_real_escape_string($conexion, $_POST['apellido_Mat']);
                    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
                    $fecha_nacimiento = mysqli_real_escape_string($conexion, $_POST['fecha_nacimiento']);
                    $edad = mysqli_real_escape_string($conexion, $_POST['edad']);
                    $sexo = mysqli_real_escape_string($conexion, $_POST['sexo']);
                    $domicilio = mysqli_real_escape_string($conexion, $_POST['domicilio']);
                    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
                    $whatsapp = mysqli_real_escape_string($conexion, $_POST['whatsapp']);

                    $actualizar_info = "UPDATE clientes SET
                        apellido_Pat = '$apellido_Pat',
                        apellido_Mat = '$apellido_Mat',
                        nombre = '$nombre',
                        fecha_nacimiento = '$fecha_nacimiento',
                        edad = '$edad',
                        sexo = '$sexo',
                        domicilio = '$domicilio',
                        correo = '$correo',
                        whatsapp = '$whatsapp'
                        WHERE id_cliente = '$id_cliente'";

                    $continuar = mysqli_query($conexion, $actualizar_info);

                    if ($continuar) {
                        echo "<div class='mensaje-exito'>";
                        echo "<h3> Información actualizada correctamente</h3>";
                        echo "<p>Cliente: <strong>$id_cliente</strong></p>";
                        echo "</div>";
                    } else {
                        echo "<p style='color:red; text-align:center;'>Error al actualizar datos: " . mysqli_error($conexion) . "</p>";
                    }
                }

                // Obtener datos del cliente
                $consulta = "SELECT * FROM clientes WHERE id_cliente = '$id_cliente'";
                $resultado = mysqli_query($conexion, $consulta);

                if (mysqli_num_rows($resultado) > 0) {
                    $cliente = mysqli_fetch_assoc($resultado);
                    ?>

                    <form method="POST" action="modificarCte.php">
                        <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($cliente['id_cliente']); ?>">

                        <label>ID Cliente:</label>
                        <input type="text" value="<?php echo htmlspecialchars($cliente['id_cliente']); ?>" disabled>

                        <label>Apellido Paterno:</label>
                        <input type="text" name="apellido_Pat" value="<?php echo htmlspecialchars($cliente['apellido_Pat']); ?>" required>

                        <label>Apellido Materno:</label>
                        <input type="text" name="apellido_Mat" value="<?php echo htmlspecialchars($cliente['apellido_Mat']); ?>" required>

                        <label>Nombre:</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>

                        <label>Fecha de Nacimiento:</label>
                        <input type="date" name="fecha_nacimiento" value="<?php echo $cliente['fecha_nacimiento']; ?>" required>

                        <label>Edad:</label>
                        <input type="number" name="edad" value="<?php echo $cliente['edad']; ?>" required>

                        <label>Sexo:</label>
                        <select name="sexo" required>
                            <option value="Femenino" <?php echo ($cliente['sexo'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            <option value="Masculino" <?php echo ($cliente['sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                            <option value="Prefiero no decirlo" <?php echo ($cliente['sexo'] == 'Prefiero no decirlo') ? 'selected' : ''; ?>>Prefiero no decirlo</option>
                        </select>

                        <label>Domicilio:</label>
                        <input type="text" name="domicilio" value="<?php echo htmlspecialchars($cliente['domicilio']); ?>" required>

                        <label>Correo:</label>
                        <input type="email" name="correo" value="<?php echo htmlspecialchars($cliente['correo']); ?>">

                        <label>WhatsApp:</label>
                        <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($cliente['whatsapp']); ?>">

                        <input type="submit" name="actualizar" value="Actualizar Cliente">
                    </form>

                    <?php
                } else {
                    echo "<p style='color:red; text-align:center;'> Cliente no encontrado con el ID '$id_cliente'.</p>";
                }
            } else {
                // Mensaje si no se proporcionó ID
                echo "<p style='color:red; text-align:center;'>No se ha proporcionado un ID de cliente.</p>";
                echo "<div style='text-align:center; margin-top:20px;'>";
                echo "<a href='../vista/consultarCte.php' style='color: #0b3d91; text-decoration: none; font-weight: 600;'>";
                echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Clientes";
                echo "</a>";
                echo "</div>";
            }

            mysqli_close($conexion);
            ?>
        </div>

        <?php if (isset($id_cliente)): ?>
        <div style="text-align: center; margin-top: 20px;">
            <a href="../vista/consultarCte.php" style="color: #0b3d91; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Volver a la lista de Clientes
            </a>
        </div>
        <?php endif; ?>
    </main>

    <!-- PIE DE PÁGINA -->
  <?php require "../vista/footer.php"; ?>
</body>
</html>