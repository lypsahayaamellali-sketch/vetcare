<?php
// Conexión a la base de datos y consulta
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "vetcare";

$conexion = new mysqli($server, $user, $pass, $db);
if ($conexion->connect_error) {
    die("<p class='mensaje-vacio'>Error de conexión: " . $conexion->connect_error . "</p>");
}

$sql = "SELECT id_empleado, nombre, apellido_Pat, apellido_Mat, puesto, sueldo, correo, telefono 
        FROM empleados 
        ORDER BY apellido_Pat, apellido_Mat, nombre";

$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    echo "<table class='tabla-empleados'>";
    echo "<thead>
            <tr>
                <th>ID Empleado</th>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Puesto</th>
                <th>Sueldo</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
          </thead><tbody>";

    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$fila['id_empleado']}</td>
                <td>{$fila['nombre']}</td>
                <td>{$fila['apellido_Pat']}</td>
                <td>{$fila['apellido_Mat']}</td>
                <td>{$fila['puesto']}</td>
                <td>$" . number_format($fila['sueldo'], 2) . "</td>
                <td>{$fila['correo']}</td>
                <td>{$fila['telefono']}</td>
                <td class='acciones'>
                    <a href='../control/modificarEmp.php?id_empleado={$fila['id_empleado']}' class='btn btn-success btn-sm'>
                        <i class='fas fa-edit'></i> Modificar
                    </a>
                    <a href='../control/eliminarEmp.php?id_empleado={$fila['id_empleado']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Estás seguro de que deseas eliminar al empleado {$fila['id_empleado']}?\")'>
                        <i class='fas fa-trash-alt'></i> Eliminar
                    </a>
                </td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<p class='mensaje-vacio'>No hay empleados registrados aún.</p>";
}

$conexion->close();
?>