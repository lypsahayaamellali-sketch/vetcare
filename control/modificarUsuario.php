<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario - Supreme Vet Care</title>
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

        .campo-info {
            background: #e9ecef;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 10px;
            color: #495057;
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
        <h1 style="text-align: center; color: #0b3d91; margin-bottom: 20px;">Modificar Usuario</h1>
        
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

            echo "<h2 style='text-align: center; color: #0b3d91;'>Actualización de información del usuario</h2><br>";

            if (isset($_GET['id']) || isset($_POST['id'])) {
                $id_usuario = isset($_GET['id']) ? $_GET['id'] : $_POST['id'];
                $id_usuario = mysqli_real_escape_string($conexion, $id_usuario);

                // Si se envió el formulario para actualizar
                if (isset($_POST['actualizar'])) {
                    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
                    $nombre_completo = mysqli_real_escape_string($conexion, $_POST['nombre_completo']);
                    $tipo_usuario = mysqli_real_escape_string($conexion, $_POST['tipo_usuario']);
                    $id_empleado = mysqli_real_escape_string($conexion, $_POST['id_empleado']);
                    $activo = mysqli_real_escape_string($conexion, $_POST['activo']);

                    // Verificar si el empleado existe
                    $consultaEmpleado = "SELECT id_empleado FROM empleados WHERE id_empleado = '$id_empleado'";
                    $resultadoEmpleado = mysqli_query($conexion, $consultaEmpleado);
                    
                    if (mysqli_num_rows($resultadoEmpleado) == 0) {
                        echo "<p style='color:red; text-align:center;'>Error: El ID de empleado '$id_empleado' no existe.</p>";
                    } else {
                        $actualizar_info = "UPDATE usuarios SET
                            usuario = '$usuario',
                            nombre_completo = '$nombre_completo',
                            tipo_usuario = '$tipo_usuario',
                            id_empleado = '$id_empleado',
                            activo = '$activo'
                            WHERE id = '$id_usuario'";

                        $continuar = mysqli_query($conexion, $actualizar_info);

                        if ($continuar) {
                            echo "<div class='mensaje-exito'>";
                            echo "<h3> Información actualizada correctamente</h3>";
                            echo "<p>Usuario: <strong>$usuario</strong> (ID: $id_usuario)</p>";
                            echo "</div>";
                        } else {
                            echo "<p style='color:red; text-align:center;'>Error al actualizar datos: " . mysqli_error($conexion) . "</p>";
                        }
                    }
                }

                // Obtener datos del usuario
                $consulta = "SELECT * FROM usuarios WHERE id = '$id_usuario'";
                $resultado = mysqli_query($conexion, $consulta);

                if (mysqli_num_rows($resultado) > 0) {
                    $usuario = mysqli_fetch_assoc($resultado);
                    ?>

                    <form method="POST" action="modificarUsuario.php">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">

                        <label>ID Usuario:</label>
                        <div class="campo-info"><?php echo htmlspecialchars($usuario['id']); ?></div>

                        <label>Usuario:</label>
                        <input type="text" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required>

                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>

                        <label>Tipo de Usuario:</label>
                        <select name="tipo_usuario" required>
                            <option value="Administrador" <?php echo ($usuario['tipo_usuario'] == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
                            <option value="Veterinario" <?php echo ($usuario['tipo_usuario'] == 'Veterinario') ? 'selected' : ''; ?>>Veterinario</option>
                            <option value="Recepcionista" <?php echo ($usuario['tipo_usuario'] == 'Recepcionista') ? 'selected' : ''; ?>>Recepcionista</option>
                            <option value="Asistente" <?php echo ($usuario['tipo_usuario'] == 'Asistente') ? 'selected' : ''; ?>>Asistente</option>
                        </select>

                        <label>ID Empleado:</label>
                        <input type="text" name="id_empleado" value="<?php echo htmlspecialchars($usuario['id_empleado']); ?>" required>

                        <label>Estado:</label>
                        <select name="activo" required>
                            <option value="1" <?php echo ($usuario['activo'] == 1) ? 'selected' : ''; ?>>Activo</option>
                            <option value="0" <?php echo ($usuario['activo'] == 0) ? 'selected' : ''; ?>>Inactivo</option>
                        </select>

                        <label>Fecha de Creación:</label>
                        <div class="campo-info"><?php echo htmlspecialchars($usuario['fecha_creacion']); ?></div>

                        <input type="submit" name="actualizar" value="Actualizar Usuario">
                    </form>

                    <?php
                } else {
                    echo "<p style='color:red; text-align:center;'> Usuario no encontrado con el ID '$id_usuario'.</p>";
                }
            } else {
                // Formulario inicial de búsqueda
                ?>
                <form method="GET" action="modificarUsuario.php">
                    <label>ID del usuario:</label>
                    <input type="text" name="id" placeholder="Ejemplo: 1, 2, 3..." required>
                    <input type="submit" value="Buscar Usuario">
                </form>
                <?php
            }

            mysqli_close($conexion);
            ?>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="../vista/consultarUser.php" style="color: #0b3d91; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Volver a la lista de Usuarios
            </a>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
  <?php require "../vista/footer.php"; ?>
</body>
</html>