<?php
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "vetcare";

// Conexión
$conexion = new mysqli($server, $user, $pass, $db);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta para obtener todas las mascotas
$sql = "SELECT 
            m.id_mascota,
            m.nombre,
            m.propietario,
            m.especie,
            m.raza,
            m.peso,
            m.fecha_nacimiento,
            m.fecha_registro,
            m.id_cliente
        FROM mascotas m
        ORDER BY m.fecha_registro DESC";

$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    echo '
    <div class="contenedor-tabla">
        <table class="tabla-mascotas">
            <thead>
                <tr>
                    <th>ID Mascota</th>
                    <th>Nombre</th>
                    <th>Propietario</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Peso (kg)</th>
                    <th>Fecha Nacimiento</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>';

    while ($fila = $resultado->fetch_assoc()) {
        // Formatear fechas
        $fecha_nacimiento = date('d/m/Y', strtotime($fila['fecha_nacimiento']));
        $fecha_registro = date('d/m/Y H:i', strtotime($fila['fecha_registro']));
        
        // Escapar datos para seguridad
        $id_mascota = htmlspecialchars($fila['id_mascota']);
        $nombre = htmlspecialchars($fila['nombre']);
        $propietario = htmlspecialchars($fila['propietario']);
        $especie = htmlspecialchars($fila['especie']);
        $raza = htmlspecialchars($fila['raza']);
        $peso = htmlspecialchars($fila['peso']);
        $id_cliente = htmlspecialchars($fila['id_cliente']);

        echo "
                <tr>
                    <td>{$id_mascota}</td>
                    <td>{$nombre}</td>
                    <td>{$propietario}</td>
                    <td>{$especie}</td>
                    <td>{$raza}</td>
                    <td>{$peso}</td>
                    <td>{$fecha_nacimiento}</td>
                    <td>{$fecha_registro}</td>
                    <td class='acciones'>
                        <a href='../control/modificarMascota.php?id_mascota={$id_mascota}' class='btn btn-modificar' title='Modificar Mascota'>
                            <i class='fas fa-edit'></i> Modificar
                        </a>
                        <a href='../control/eliminarMascota.php?id_mascota={$id_mascota}' class='btn btn-eliminar' title='Eliminar Mascota' onclick='return confirm(\"¿Estás seguro de que deseas eliminar a {$nombre}?\");'>
                            <i class='fas fa-trash-alt'></i> Eliminar
                        </a>
                    </td>
                </tr>";
    }

    echo '
            </tbody>
        </table>
    </div>';
} else {
    echo '
    <div class="sin-registros">
        <div class="icono-sin-registros">
            <i class="fas fa-paw"></i>
        </div>
        <h3>No hay mascotas registradas</h3>
        <p>No se encontraron mascotas en la base de datos.</p>
        <a href="agregarMascota.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Registrar Primera Mascota
        </a>
    </div>';
}

$conexion->close();
?>