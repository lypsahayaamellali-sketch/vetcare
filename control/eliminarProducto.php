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
    <title>Eliminar Producto - Supreme Vet Care</title>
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

        .info-producto {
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
<header class="encabezado">
    <div class="contenedor-logo">
        <img src="../vista/imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
        <h1>Gestión Veterinaria</h1>
    </div>
</header>

<nav class="barra-navegacion">
    <ul>
        <li><a href="../vista/perfilAdmin.html"><i class="fas fa-home"></i> Inicio</a></li>
        <li><a href="../vista/iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
</nav>

<main class="contenido">
    <div class="contenedor-eliminar">
        <div class="icono-eliminar">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <h1>Eliminar Producto</h1>

        <?php
        // Verificar si se recibió el ID del producto por GET
        if (isset($_GET['id'])) {
            $id_producto = mysqli_real_escape_string($conexion, $_GET['id']);

            // Confirmación de eliminación
            if (isset($_POST['confirmar_eliminar'])) {
                $eliminar = "DELETE FROM productos WHERE id_producto = '$id_producto'";
                $resultado = mysqli_query($conexion, $eliminar);

                if ($resultado) {
                    echo "<div class='exito'>
                            <h3>✅ Producto eliminado correctamente</h3>
                            <p>El producto con ID <strong>'$id_producto'</strong> ha sido eliminado permanentemente.</p>
                          </div>
                          <center>
                            <a href='../vista/consultarPro.php' class='btn-volver'>
                                <i class='fas fa-arrow-left'></i> Volver a la lista de Productos
                            </a>
                          </center>";
                } else {
                    echo "<div class='advertencia'>
                            <h3>❌ Error al eliminar producto</h3>
                            <p>Error: " . mysqli_error($conexion) . "</p>
                          </div>
                          <center>
                            <a href='../vista/consultarPro.php' class='btn-volver'>
                                <i class='fas fa-arrow-left'></i> Volver a la lista de Productos
                            </a>
                          </center>";
                }
            }
            // Cancelación
            elseif (isset($_POST['cancelar'])) {
                echo "<div class='exito'>
                        <h3>✅ Eliminación cancelada</h3>
                        <p>El producto <strong>'$id_producto'</strong> no fue eliminado.</p>
                      </div>
                      <center>
                        <a href='../vista/consultarPro.php' class='btn-volver'>
                            <i class='fas fa-arrow-left'></i> Volver a la lista de Productos
                        </a>
                      </center>";
            }
            // Mostrar datos antes de eliminar
            else {
                $consulta = "SELECT * FROM productos WHERE id_producto = '$id_producto'";
                $resultado = mysqli_query($conexion, $consulta);

                if (mysqli_num_rows($resultado) > 0) {
                    $producto = mysqli_fetch_assoc($resultado);
                    ?>
                    <div class="advertencia">
                        <h3>⚠️ CONFIRMACIÓN REQUERIDA</h3>
                        <p>Estás a punto de eliminar permanentemente un producto. Esta acción <strong>NO SE PUEDE DESHACER</strong>.</p>
                    </div>

                    <div class="info-producto">
                        <h3>Información del producto:</h3>

                        <div class="campo"><strong>ID Producto:</strong> <?php echo htmlspecialchars($producto['id_producto']); ?></div>
                        <div class="campo"><strong>Nombre:</strong> <?php echo htmlspecialchars($producto['nombre']); ?></div>
                        <div class="campo"><strong>Descripción:</strong> <?php echo htmlspecialchars($producto['descripcion']); ?></div>
                        <div class="campo"><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></div>
                        <div class="campo"><strong>Categoría:</strong> <?php echo htmlspecialchars($producto['categoria']); ?></div>
                        <div class="campo"><strong>Stock:</strong> <?php echo htmlspecialchars($producto['stock']); ?> unidades</div>
                        <div class="campo"><strong>Fecha de creación:</strong> <?php echo htmlspecialchars($producto['fecha_creacion']); ?></div>
                    </div>

                    <form method="POST" action="eliminarProducto.php?id=<?php echo $id_producto; ?>">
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
                    echo "<div class='advertencia'>
                            <h3>❌ Producto no encontrado</h3>
                            <p>No se encontró ningún producto con el ID <strong>'$id_producto'</strong>.</p>
                          </div>
                          <center>
                            <a href='../vista/consultarPro.php' class='btn-volver'>
                                <i class='fas fa-arrow-left'></i> Volver a la lista de Productos
                            </a>
                          </center>";
                }
            }
        } else {
            // Si no se proporcionó ID
            echo "<div class='advertencia'>
                    <h3>❌ Error</h3>
                    <p>No se ha especificado un producto para eliminar.</p>
                  </div>
                  <center>
                    <a href='../vista/consultarPro.php' class='btn-volver'>
                        <i class='fas fa-arrow-left'></i> Volver a la lista de Productos
                    </a>
                  </center>";
        }

        mysqli_close($conexion);
        ?>
    </div>
</main>

<?php require "../vista/footer.php"; ?>
</body>
</html>