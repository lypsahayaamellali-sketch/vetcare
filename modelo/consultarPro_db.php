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

$sql = "SELECT id_producto, nombre, descripcion, precio, categoria, stock 
        FROM productos 
        WHERE activo = 1 
        ORDER BY id_producto ASC";

$resultado = $conexion->query($sql);

// Agregar estilos inline para los botones
echo "<style>
.acciones {
    display: flex;
    gap: 5px;
    justify-content: center;
    flex-wrap: nowrap;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 0.8rem;
    text-decoration: none;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-success {
    background-color: #ffc107;
    color: white;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-success:hover {
    background-color: #e0a800;
    text-decoration: none;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.btn-danger:hover {
    background-color: #c82333;
    text-decoration: none;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

@media (max-width: 768px) {
    .acciones {
        flex-direction: column;
        gap: 3px;
    }
    
    .btn-sm {
        padding: 4px 8px;
        font-size: 0.7rem;
        justify-content: center;
    }
}
</style>";

if ($resultado && $resultado->num_rows > 0) {
    echo "<table class='tabla-productos'>";
    echo "<thead>
            <tr>
              <th>ID Producto</th>
              <th>Nombre</th>
              <th>Descripción</th>
              <th>Precio</th>
              <th>Categoría</th>
              <th>Stock</th>
              <th>Acciones</th>
            </tr>
          </thead><tbody>";

    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$fila['id_producto']}</td>
                <td>{$fila['nombre']}</td>
                <td>{$fila['descripcion']}</td>
                <td>$" . number_format($fila['precio'], 2) . "</td>
                <td>{$fila['categoria']}</td>
                <td>{$fila['stock']} unidades</td>
                <td class='acciones'>
                    <a href='../control/modificarProducto.php?id={$fila['id_producto']}' class='btn-sm btn-success'>
                        <i class='fas fa-edit'></i> Modificar
                    </a>
                    <a href='../control/eliminarProducto.php?id={$fila['id_producto']}' class='btn-sm btn-danger' onclick='return confirm(\"¿Estás seguro de que deseas eliminar el producto {$fila['nombre']}?\")'>
                        <i class='fas fa-trash-alt'></i> Eliminar
                    </a>
                </td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<p class='mensaje-vacio'>No hay productos registrados aún.</p>";
}

$conexion->close();
?>