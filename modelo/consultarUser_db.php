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

$sql = "SELECT id, usuario, contraseña, nombre_completo, tipo_usuario, fecha_creacion, activo, id_empleado 
        FROM usuarios ORDER BY id ASC";

$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    echo "<table class='tabla-usuarios'>";
    echo "<thead>
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Contraseña</th>
              <th>Nombre Completo</th>
              <th>Tipo de Usuario</th>
              <th>Fecha de Creación</th>
              <th>Estado</th>
              <th>ID Empleado</th>
              <th>Acciones</th>
            </tr>
          </thead><tbody>";

    while ($fila = $resultado->fetch_assoc()) {
        $estado = $fila['activo'] == 1 ? 'Activo' : 'Inactivo';
        $clase_estado = $fila['activo'] == 1 ? 'estado-activo' : 'estado-inactivo';
        
        echo "<tr>
                <td>{$fila['id']}</td>
                <td>{$fila['usuario']}</td>
                <td>••••••••</td>
                <td>{$fila['nombre_completo']}</td>
                <td>{$fila['tipo_usuario']}</td>
                <td>{$fila['fecha_creacion']}</td>
                <td><span class='{$clase_estado}'>{$estado}</span></td>
                <td>{$fila['id_empleado']}</td>
                <td class='acciones'>
                    <a href='../control/modificarUsuario.php?id={$fila['id']}' class='btn btn-success btn-sm'>
                        <i class='fas fa-edit'></i> Modificar
                    </a>
                    <a href='../control/eliminarUser.php?id={$fila['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Estás seguro de que deseas eliminar al usuario {$fila['usuario']}?\")'>
                        <i class='fas fa-trash-alt'></i> Eliminar
                    </a>
                </td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<p class='mensaje-vacio'>No hay usuarios registrados aún.</p>";
}

$conexion->close();
?>