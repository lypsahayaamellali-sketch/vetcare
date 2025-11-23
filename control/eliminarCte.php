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
    <title>Eliminar Cliente - Supreme Vet Care</title>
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
        
        .info-cliente {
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

        .botones-accion {
            display: flex;
            gap: 10px;
            margin-top: 20px;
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
            <li><a href="../vista/perfilRecep.html"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="../vista/iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenido">
        <div class="contenedor-eliminar">
            <div class="icono-eliminar">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            
            <h1>Eliminar Cliente</h1>

            <?php
            // Verificar si se recibió el ID del cliente por GET
            if (isset($_GET['id'])) {
                $id_cliente = mysqli_real_escape_string($conexion, $_GET['id']);

                // Si se confirmó la eliminación
                if (isset($_POST['confirmar_eliminar'])) {
                    $eliminar = "DELETE FROM clientes WHERE id_cliente = '$id_cliente'";
                    $resultado = mysqli_query($conexion, $eliminar);

                    if ($resultado) {
                        echo "<div class='exito'>";
                        echo "<h3>✅ Cliente eliminado correctamente</h3>";
                        echo "<p>El cliente con ID <strong>'$id_cliente'</strong> ha sido eliminado permanentemente.</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarCte.php' class='btn-volver'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Clientes";
                        echo "</a>";
                        echo "</center>";
                    } else {
                        echo "<div class='advertencia'>";
                        echo "<h3>❌ Error al eliminar cliente</h3>";
                        echo "<p>Error: " . mysqli_error($conexion) . "</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarCte.php' class='btn-volver'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Clientes";
                        echo "</a>";
                        echo "</center>";
                    }
                }
                // Si se canceló la eliminación
                elseif (isset($_POST['cancelar'])) {
                    echo "<div class='exito'>";
                    echo "<h3>✅ Eliminación cancelada</h3>";
                    echo "<p>El cliente <strong>'$id_cliente'</strong> no fue eliminado.</p>";
                    echo "</div>";
                    
                    echo "<center>";
                    echo "<a href='../vista/consultarCte.php' class='btn-volver'>";
                    echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Clientes";
                    echo "</a>";
                    echo "</center>";
                }
                // Mostrar información del cliente para confirmar
                else {
                    $consulta = "SELECT * FROM clientes WHERE id_cliente = '$id_cliente'";
                    $resultado = mysqli_query($conexion, $consulta);

                    if (mysqli_num_rows($resultado) > 0) {
                        $cliente = mysqli_fetch_assoc($resultado);
                        ?>

                        <div class="advertencia">
                            <h3>⚠️ CONFIRMACIÓN REQUERIDA</h3>
                            <p>Estás a punto de eliminar permanentemente a un cliente. Esta acción <strong>NO SE PUEDE DESHACER</strong>.</p>
                        </div>

                        <div class="info-cliente">
                            <h3>Información del cliente a eliminar:</h3>
                            
                            <div class="campo">
                                <strong>ID Cliente:</strong> <?php echo htmlspecialchars($cliente['id_cliente']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Nombre completo:</strong> 
                                <?php echo htmlspecialchars($cliente['nombre']) . ' ' . 
                                             htmlspecialchars($cliente['apellido_Pat']) . ' ' . 
                                             htmlspecialchars($cliente['apellido_Mat']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Edad:</strong> <?php echo $cliente['edad']; ?> años
                            </div>
                            
                            <div class="campo">
                                <strong>Sexo:</strong> <?php echo htmlspecialchars($cliente['sexo']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Correo:</strong> <?php echo htmlspecialchars($cliente['correo']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>WhatsApp:</strong> <?php echo htmlspecialchars($cliente['whatsapp']); ?>
                            </div>
                            
                            <div class="campo">
                                <strong>Domicilio:</strong> <?php echo htmlspecialchars($cliente['domicilio']); ?>
                            </div>
                        </div>

                        <form method="POST" action="eliminarCte.php?id=<?php echo $id_cliente; ?>">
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
                        echo "<h3>❌ Cliente no encontrado</h3>";
                        echo "<p>No se encontró ningún cliente con el ID <strong>'$id_cliente'</strong>.</p>";
                        echo "</div>";
                        
                        echo "<center>";
                        echo "<a href='../vista/consultarCte.php' class='btn-volver'>";
                        echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Clientes";
                        echo "</a>";
                        echo "</center>";
                    }
                }
            } else {
                // Si no se proporcionó ID, mostrar mensaje de error
                echo "<div class='advertencia'>";
                echo "<h3>❌ Error</h3>";
                echo "<p>No se ha especificado un cliente para eliminar.</p>";
                echo "</div>";
                
                echo "<center>";
                echo "<a href='../vista/consultarCte.php' class='btn-volver'>";
                echo "<i class='fas fa-arrow-left'></i> Volver a la lista de Clientes";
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