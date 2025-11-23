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

$sql = "SELECT id_cliente, apellido_Pat, apellido_Mat, nombre, fecha_nacimiento, edad, sexo, domicilio, correo, whatsapp 
        FROM clientes ORDER BY id_cliente ASC";

$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    echo "<table class='tabla-clientes'>";
    echo "<thead>
            <tr>
              <th>ID Cliente</th>
              <th>Apellido Paterno</th>
              <th>Apellido Materno</th>
              <th>Nombre</th>
              <th>Fecha de Nacimiento</th>
              <th>Edad</th>
              <th>Sexo</th>
              <th>Domicilio</th>
              <th>Correo</th>
              <th>WhatsApp</th>
              <th>Acciones</th>
            </tr>
          </thead><tbody>";

    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$fila['id_cliente']}</td>
                <td>{$fila['apellido_Pat']}</td>
                <td>{$fila['apellido_Mat']}</td>
                <td>{$fila['nombre']}</td>
                <td>{$fila['fecha_nacimiento']}</td>
                <td>{$fila['edad']}</td>
                <td>{$fila['sexo']}</td>
                <td>{$fila['domicilio']}</td>
                <td>{$fila['correo']}</td>
                <td>{$fila['whatsapp']}</td>
                <td class='acciones'>
                    <a href='../control/modificarCte.php?id={$fila['id_cliente']}' class='btn btn-success btn-sm'>
                        <i class='fas fa-edit'></i> Modificar
                    </a>
                    <a href='../control/eliminarCte.php?id={$fila['id_cliente']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Estás seguro de que quieres eliminar este cliente?\")'>
                        <i class='fas fa-trash-alt'></i> Eliminar
                    </a>
                </td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<p class='mensaje-vacio'>No hay clientes registrados aún.</p>";
}

$conexion->close();
?>