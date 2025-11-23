<?php
session_start();

// Datos de conexión
$server = "localhost";
$user = "root";
$pass = "";
$db = "vetcare";

// Crear conexión
$conexion = new mysqli($server, $user, $pass, $db);

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// Verificar envío del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña']; 

    // Consulta preparada para evitar inyecciones SQL
    $sql = "SELECT * FROM usuarios WHERE usuario = ? AND contraseña = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $usuario, $contraseña);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Si existe el usuario
    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();

        // Guardar datos en sesión
        $_SESSION['usuario'] = $fila['usuario'];
        $_SESSION['tipo_usuario'] = $fila['tipo_usuario'];

        // Redireccionar según tipo de usuario
        switch ($fila['tipo_usuario']) {
            case 'administrador':
                header("Location: perfilAdmin.html");
                break;
            case 'gerente':
                header("Location: perfilGerente.html");
                break;
            case 'veterinario':
                header("Location: perfilVeterinario.html");
                break;
            case 'recepcionista':
                header("Location: perfilRecep.html");
                break;
            default:
                echo "⚠️ Tipo de usuario no reconocido.";
                exit;
        }
        exit;
    } else {
        echo "<script>
                alert('❌ Usuario o contraseña incorrectos.');
                window.location.href = 'iniciarSesion.html';
              </script>";
    }

    $stmt->close();
}

$conexion->close();
?>
