<?php
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "vetcare";

// Conexión
$conexion = new mysqli($server, $user, $pass, $db);
if ($conexion->connect_error) {
    die("
        <div style='
            background: #fee;
            border: 2px solid #fcc;
            border-radius: 10px;
            padding: 20px;
            margin: 20px;
            color: #c33;
            text-align: center;
            font-family: Arial, sans-serif;
        '>
            <h3>❌ Error de conexión</h3>
            <p>" . $conexion->connect_error . "</p>
        </div>
    ");
}

if (isset($_POST['registro'])) {

    // Capturar datos del formulario
    $nombre       = $_POST['nombre'];
    $descripcion  = $_POST['descripcion'];
    $precio       = $_POST['precio'];
    $categoria    = $_POST['categoria'];
    $stock        = $_POST['stock'];

    // Generar ID personalizado para producto
    $prefijo = "PRO-25";
    $numero = 1;

    $consultaUltimo = "SELECT id_producto FROM productos ORDER BY id_producto DESC LIMIT 1";
    $resultado = $conexion->query($consultaUltimo);
    
    if ($resultado && $resultado->num_rows > 0) {
        $ultimoID = $resultado->fetch_assoc()['id_producto'];
        
        if (preg_match('/^PRO-25(\d{3})$/', $ultimoID, $coincidencia)) {
            $numero = intval($coincidencia[1]) + 1;
        } else {
            $consultaMax = "SELECT MAX(CAST(SUBSTRING(id_producto, 8) AS UNSIGNED)) as max_num 
                           FROM productos 
                           WHERE id_producto LIKE 'PRO-25%' 
                           AND LENGTH(id_producto) = 9";
            $resultMax = $conexion->query($consultaMax);
            if ($resultMax && $resultMax->num_rows > 0) {
                $fila = $resultMax->fetch_assoc();
                $numero = ($fila['max_num'] > 0) ? $fila['max_num'] + 1 : 1;
            }
        }
    }

    $id_producto = $prefijo . str_pad($numero, 3, "0", STR_PAD_LEFT);
    
    // Insertar producto en la base de datos
    $sql = "INSERT INTO productos 
        (id_producto, nombre, descripcion, precio, categoria, stock)
        VALUES 
        ('$id_producto', '$nombre', '$descripcion', $precio, '$categoria', $stock)";

    if ($conexion->query($sql) === TRUE) {
        echo "
        <div style='
            background: #f0f8ff;
            border: 2px solid #5dade2;
            border-radius: 10px;
            padding: 25px;
            margin: 20px auto;
            max-width: 500px;
            text-align: center;
            font-family: \"Poppins\", sans-serif;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        '>
            <div style='
                font-size: 48px;
                color: #28a745;
                margin-bottom: 15px;
            '>✅</div>
            <h3 style='
                color: #3674B5;
                margin-bottom: 15px;
                font-size: 1.5rem;
            '>Producto registrado exitosamente</h3>
            <div style='
                background: white;
                padding: 15px;
                border-radius: 6px;
                border: 1px solid #c0ddf9;
                margin: 10px 0;
                text-align: left;
            '>
                <p style='margin: 8px 0;'><strong>ID asignado:</strong> <span style='color: #3674B5; font-weight: bold;'>$id_producto</span></p>
                <p style='margin: 8px 0;'><strong>Nombre:</strong> $nombre</p>
                <p style='margin: 8px 0;'><strong>Categoría:</strong> $categoria</p>
                <p style='margin: 8px 0;'><strong>Precio:</strong> $" . number_format($precio, 2) . "</p>
                <p style='margin: 8px 0;'><strong>Stock:</strong> $stock unidades</p>
                <p style='margin: 8px 0;'><strong>Descripción:</strong> $descripcion</p>
            </div>
            <div style='margin-top: 20px;'>
                <a href='../vista/consultarPro.php' style='
                    background: #3674B5;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                    margin: 5px;
                ' onmouseover='this.style.background=\"#2a5d94\"' 
                   onmouseout='this.style.background=\"#3674B5\"'>
                    <i class=\"fas fa-list\"></i> Ver lista de Productos
                </a>
                <a href='../vista/agregarProducto.html' style='
                    background: #28a745;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                    margin: 5px;
                ' onmouseover='this.style.background=\"#218838\"' 
                   onmouseout='this.style.background=\"#28a745\"'>
                    <i class=\"fas fa-plus\"></i> Agregar otro producto
                </a>
            </div>
        </div>
        ";
    } else {
        echo "
        <div style='
            background: #fee;
            border: 2px solid #fcc;
            border-radius: 10px;
            padding: 25px;
            margin: 20px auto;
            max-width: 500px;
            text-align: center;
            font-family: \"Poppins\", sans-serif;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        '>
            <div style='
                font-size: 48px;
                color: #dc3545;
                margin-bottom: 15px;
            '>❌</div>
            <h3 style='
                color: #c33;
                margin-bottom: 15px;
                font-size: 1.5rem;
            '>Error al registrar producto</h3>
            <p style='
                background: white;
                padding: 12px;
                border-radius: 6px;
                border: 1px solid #fcc;
                font-size: 1rem;
                color: #c33;
                margin: 10px 0;
            '>
                " . $conexion->error . "
            </p>
            <div style='margin-top: 20px;'>
                <a href='javascript:history.back()' style='
                    background: #6c757d;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                ' onmouseover='this.style.background=\"#5a6268\"' 
                   onmouseout='this.style.background=\"#6c757d\"'>
                    <i class=\"fas fa-arrow-left\"></i> Intentar de nuevo
                </a>
            </div>
        </div>
        ";
    }
}

$conexion->close();
?>