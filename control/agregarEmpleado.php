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
    $apellido_Pat     = $_POST['apellido_Pat'];
    $apellido_Mat     = $_POST['apellido_Mat'];
    $nombre           = $_POST['nombre'];
    $puesto           = $_POST['puesto'];
    $sueldo           = $_POST['sueldo'];
    $domicilio        = $_POST['domicilio'];
    $correo           = $_POST['correo'];
    $telefono         = $_POST['telefono'];

    $prefijo = "EMP-25";
    $numero = 1;

    $consultaUltimo = "SELECT id_empleado FROM empleados ORDER BY id_empleado DESC LIMIT 1";
    $resultado = $conexion->query($consultaUltimo);
    
    if ($resultado && $resultado->num_rows > 0) {
        $ultimoID = $resultado->fetch_assoc()['id_empleado'];
        
        if (preg_match('/^EMP-25(\d{4})$/', $ultimoID, $coincidencia)) {
            $numero = intval($coincidencia[1]) + 1;
        } else {
            $consultaMax = "SELECT MAX(CAST(SUBSTRING(id_empleado, 8) AS UNSIGNED)) as max_num 
                           FROM empleados 
                           WHERE id_empleado LIKE 'EMP-25%' 
                           AND LENGTH(id_empleado) = 11";
            $resultMax = $conexion->query($consultaMax);
            if ($resultMax && $resultMax->num_rows > 0) {
                $fila = $resultMax->fetch_assoc();
                $numero = ($fila['max_num'] > 0) ? $fila['max_num'] + 1 : 1;
            }
        }
    }

    $id_empleado = $prefijo . str_pad($numero, 4, "0", STR_PAD_LEFT);
    $sql = "INSERT INTO empleados 
        (id_empleado, apellido_Pat, apellido_Mat, nombre, puesto, sueldo, domicilio, correo, telefono)
        VALUES 
        ('$id_empleado', '$apellido_Pat', '$apellido_Mat', '$nombre', '$puesto', $sueldo, 
        '$domicilio', '$correo', '$telefono')";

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
            '>Empleado registrado exitosamente</h3>
            <p style='
                background: white;
                padding: 12px;
                border-radius: 6px;
                border: 1px solid #c0ddf9;
                font-size: 1.1rem;
                color: #2d2d2d;
                margin: 10px 0;
            '>
                <strong>ID asignado:</strong> <span style='color: #3674B5; font-weight: bold;'>$id_empleado</span>
            </p>
            <div style='margin-top: 20px;'>
                <a href='../vista/consultarEmp.php' style='
                    background: #3674B5;
                    color: white;
                    padding: 10px 20px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: 600;
                    display: inline-block;
                    transition: all 0.3s ease;
                ' onmouseover='this.style.background=\"#2a5d94\"' 
                   onmouseout='this.style.background=\"#3674B5\"'>
                    Volver a lista de Empleados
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
            '>Error al registrar empleado</h3>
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
                    Intentar de nuevo
                </a>
            </div>
        </div>
        ";
    }
}

$conexion->close();
?>