<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "vetcare";

$conexion = mysqli_connect($server, $user, $pass, $db);

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Usuario - Supreme Vet Care</title>
    <link rel="stylesheet" href="../vista/css/estilos_index.css">
    <link rel="stylesheet" href="../css/estilos_insertar.css">
    <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
    <style>
        .contenedor-eliminar {
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
            background: #f0f8ff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 5px solid #d9534f;
        }
        
        .info-usuario {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 5px solid #d9534f;
        }
        
        .advertencia {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
            text-align: center;
        }
        
        .exito {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #c3e6cb;
            text-align: center;
        }
        
        .btn-eliminar {
            background: #d9534f;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin: 10px 0;
            transition: all 0.3s ease;
        }
        
        .btn-eliminar:hover {
            background: #c9302c;
            transform: translateY(-2px);
        }
        
        .btn-cancelar {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .btn-cancelar:hover {
            background: #5a6268;
            transform: translateY(-2px);
            text-decoration: none;
            color: white;
        }
        
        .campo {
            margin: 10px 0;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
        }
        
        .campo strong {
            color: #0b3d91;
        }

        .icono-eliminar {
            text-align: center;
            font-size: 40px;
            color: #d9534f;
            margin-bottom: 15px;
        }

        h1 {
            text-align: center;
            color: #d9534f;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #0b3d91;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #d9534f;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 16px;
        }

        .btn-volver {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
            text-align: center;
        }

        .btn-volver:hover {
            background: #2980b9;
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
        <div class="contenedor-eliminar">
            <div class="icono-eliminar">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            
            <h1>Eliminar Usuario</h1>

            <?php
            // Verificar si se recibió el ID del usuario por GET
            if (isset($_GET['id'])) {
                $id_usuario = mysqli_real_escape_string($conexion, $_GET['id']);

                // Si se confirmó la eliminación
                if (isset($_POST['confirmar_eliminar'])) {
                    $eliminar = "DELETE FROM usuarios WHERE id = '$id_usuario'";
                    $resultado = mysqli_query($conexion, $eliminar);

                    if ($resultado) {
                        echo "<div class='exito'>";
                        echo "<h3>✅ Usuario eliminado correctamente</h3>";
                        echo "<p>El usuario con ID <strong>'$id_usuario'</strong> ha sido eliminado permanentemente.</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarUser.php' class='btn-volver'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Usuarios";
                        echo "</a>";
                        echo "</center>";
                    } else {
                        echo "<div class='advertencia'>";
                        echo "<h3>❌ Error al eliminar usuario</h3>";
                        echo "<p>Error: " . mysqli_error($conexion) . "</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarUser.php' class='btn-volver'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Usuarios";
                        echo "</a>";
                        echo "</center>";
                    }
                }
                // Si se canceló la eliminación
                elseif (isset($_POST['cancelar'])) {
                    echo "<div class='exito'>";
                    echo "<h3>✅ Eliminación cancelada</h3>";
                    echo "<p>El usuario <strong>'$id_usuario'</strong> no fue eliminado.</p>";
                    echo "</div>";
                    
                    echo "<center>";
                    echo "<a href='../vista/consultarUser.php' class='btn-volver'>";
                    echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Usuarios";
                    echo "</a>";
                    echo "</center>";
                }
                // Mostrar información del usuario para confirmar
                else {
                    $consulta = "SELECT * FROM usuarios WHERE id = '$id_usuario'";
                    $resultado = mysqli_query($conexion, $consulta);

                    if (mysqli_num_rows($resultado) > 0) {
                        $usuario = mysqli_fetch_assoc($resultado);
                        ?>

                        <div class="advertencia">
                            <h3>⚠️ CONFIRMACIÓN REQUERIDA</h3>
                            <p>Estás a punto de eliminar permanentemente a un usuario. Esta acción <strong>NO SE PUEDE DESHACER</strong>.</p>
                        </div>

                        <div class="info-usuario">
                            <h3>Información del usuario a eliminar:</h3>
                            
                            <div class="campo">
                                <strong>ID Usuario:</strong> <?php echo htmlspecialchars($usuario['id']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Usuario:</strong> <?php echo htmlspecialchars($usuario['usuario']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Nombre completo:</strong> <?php echo htmlspecialchars($usuario['nombre_completo']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Tipo de usuario:</strong> <?php echo htmlspecialchars($usuario['tipo_usuario']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>ID Empleado:</strong> <?php echo htmlspecialchars($usuario['id_empleado']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Fecha de creación:</strong> <?php echo htmlspecialchars($usuario['fecha_creacion']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Estado:</strong> 
                                <?php 
                                $estado = $usuario['activo'] == 1 ? 'Activo' : 'Inactivo';
                                $clase_estado = $usuario['activo'] == 1 ? 'estado-activo' : 'estado-inactivo';
                                echo "<span class='{$clase_estado}'>{$estado}</span>";
                                ?>
                            </div>
                        </div>

                        <form method="POST" action="eliminarUser.php?id=<?php echo $id_usuario; ?>">
                            <div class="botones-accion">
                                <button type="submit" name="confirmar_eliminar" class="btn-eliminar">
                                    <i class="fas fa-trash-alt"></i> CONFIRMAR ELIMINACIÓN
                                </button>
                                
                                <button type="submit" name="cancelar" class="btn-cancelar">
                                    <i class="fas fa-times"></i> CANCELAR
                                </button>
                            </div>
                        </form>

                        <?php
                    } else {
                        echo "<div class='advertencia'>";
                        echo "<h3>❌ Usuario no encontrado</h3>";
                        echo "<p>No se encontró ningún usuario con el ID <strong>'$id_usuario'</strong>.</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarUser.php' class='btn-volver'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Usuarios";
                        echo "</a>";
                        echo "</center>";
                    }
                }
            } else {
                // Si no se proporcionó ID, mostrar mensaje de error
                echo "<div class='advertencia'>";
                echo "<h3>❌ Error</h3>";
                echo "<p>No se ha especificado un usuario para eliminar.</p>";
                echo "</div>";
                
                echo "<center>";
                echo "<a href='../vista/consultarUser.php' class='btn-volver'>";
                echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Usuarios";
                echo "</a>";
                echo "</center>";
            }

            mysqli_close($conexion);
            ?>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
   <?php require "../vista/footer.php"; ?>
</body>
</html>