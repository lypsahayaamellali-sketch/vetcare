<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "vetcare";

$conexion = mysqli_connect($server, $user, $pass, $db);

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Función para mostrar el encabezado
function mostrarEncabezado() {
    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modificar Mascota - Supreme Vet Care</title>
        <link rel="stylesheet" href="../vista/css/estilos_index.css">
        <link rel="stylesheet" href="../vista/css/formNvoCte.css">
        <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
        <style>
            .contenedor-modificar {
                max-width: 800px;
                margin: 20px auto;
                padding: 30px;
                background: #f0f8ff;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            
            .info-cliente {
                background: #e7f3ff;
                padding: 10px;
                border-radius: 5px;
                margin: 10px 0;
                border-left: 3px solid #3674B5;
            }
            
            .mensaje-exito {
                background: #d4edda;
                color: #155724;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
                text-align: center;
            }
            
            .mensaje-error {
                background: #f8d7da;
                color: #721c24;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
                text-align: center;
            }
            
            .edad-calculada {
                background: #fff3cd;
                padding: 8px;
                border-radius: 4px;
                margin: 5px 0;
                border-left: 3px solid #ffc107;
                font-weight: bold;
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

    <main class="contenido-principal">';
}

// Función para mostrar el footer
function mostrarFooter() {
    echo '
    </main>

    <!-- PIE DE PÁGINA -->
      <footer>
    <table class="tabla-pie">
      <tr>
        <td class="columna-contacto">
          <center>
            <p>VetCare <i class="far fa-copyright"></i>2025 . Team Nova</p>
            <p>
              <strong><i class="fas fa-map-marker-alt"></i></strong>
              C. La Ardilla 123, Benito Juárez, 57000, Cdad. Nezahualcóyotl, Méx
            </p>
            <i class="fas fa-phone"></i> 55 8226 0659<br>    
          </center>
        </td>
      </tr>
    </table>
  </footer>
    </body>
    </html>';
}

// Mostrar encabezado
mostrarEncabezado();

// Procesar actualización
if (isset($_POST['actualizar'])) {
    $id_mascota = mysqli_real_escape_string($conexion, $_POST['id_mascota']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $especie = mysqli_real_escape_string($conexion, $_POST['especie']);
    $raza = mysqli_real_escape_string($conexion, $_POST['raza']);
    $fecha_nacimiento = mysqli_real_escape_string($conexion, $_POST['fecha_nacimiento']);
    $peso = floatval($_POST['peso']);
    
    // Validar fecha
    if (strtotime($fecha_nacimiento) > time()) {
        echo "<div class='mensaje-error'>
                <h3>❌ Fecha inválida</h3>
                <p>La fecha de nacimiento no puede ser futura.</p>
                <a href='javascript:history.back()' style='color:#0b3d91;'>← Intentar de nuevo</a>
              </div>";
        mostrarFooter();
        exit;
    }
    
    // CORRECCIÓN: Quité la coma extra y el parámetro de observaciones que no existe
    $sql = "UPDATE mascotas SET 
            nombre = ?, 
            especie = ?,
            raza = ?, 
            fecha_nacimiento = ?,
            peso = ?
            WHERE id_mascota = ?";
    
    $stmt = mysqli_prepare($conexion, $sql);
    // CORRECCIÓN: Cambié "ssssdss" por "ssssds" (6 parámetros)
    mysqli_stmt_bind_param($stmt, "ssssds", $nombre, $especie, $raza, $fecha_nacimiento, $peso, $id_mascota);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<div class='mensaje-exito'>
                <h3>✅ Mascota actualizada correctamente</h3>
                <p>Los datos de la mascota han sido actualizados exitosamente.</p>
                <a href='../vista/consultarMas.php' style='color:#0b3d91;'>← Volver a la lista de Mascotas</a>
              </div>";
    } else {
        echo "<div class='mensaje-error'>
                <h3>❌ Error al actualizar mascota</h3>
                <p>Error: " . mysqli_error($conexion) . "</p>
                <a href='javascript:history.back()' style='color:#0b3d91;'>← Intentar de nuevo</a>
              </div>";
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
    mostrarFooter();
    exit;
}

// Mostrar formulario de modificación
if (isset($_GET['id_mascota'])) {
    $id_mascota = mysqli_real_escape_string($conexion, $_GET['id_mascota']);
    
    $sql = "SELECT m.*, c.nombre as cliente_nombre, c.apellido_Pat, c.apellido_Mat, 
                   c.correo, c.whatsapp 
            FROM mascotas m
            INNER JOIN clientes c ON m.id_cliente = c.id_cliente
            WHERE m.id_mascota = '$id_mascota'";
    
    $resultado = mysqli_query($conexion, $sql);
    
    if (mysqli_num_rows($resultado) > 0) {
        $mascota = mysqli_fetch_assoc($resultado);
        $nombre_cliente = $mascota['cliente_nombre'] . ' ' . $mascota['apellido_Pat'] . ' ' . $mascota['apellido_Mat'];
        ?>
        <div class="contenedor">
            <h2>Modificar Datos de la Mascota</h2>
            
            <div class="info-cliente">
                <strong>Propietario:</strong> <?php echo htmlspecialchars($nombre_cliente); ?><br>
                <strong>ID Cliente:</strong> <?php echo htmlspecialchars($mascota['id_cliente']); ?><br>
                <strong>Contacto:</strong> <?php echo htmlspecialchars($mascota['correo']); ?> | <?php echo htmlspecialchars($mascota['whatsapp']); ?>
            </div>
            
            <form method="post" action="modificarMascota.php" class="formulario-columnas" onsubmit="return validarFormulario()">
                <input type="hidden" name="id_mascota" value="<?php echo htmlspecialchars($mascota['id_mascota']); ?>">
                
                <div class="contenedor-columnas">
                    <!-- COLUMNA IZQUIERDA -->
                    <div class="columna-izquierda">
                        <div class="grupo-formulario">
                            <label for="nombre">Nombre de la Mascota:</label>
                            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($mascota['nombre']); ?>" required>
                        </div>
                        
                        <div class="grupo-formulario">
                            <label for="especie">Especie:</label>
                            <select id="especie" name="especie" required onchange="cargarRazas()">
                                <option value="Perro" <?php echo $mascota['especie'] == 'Perro' ? 'selected' : ''; ?>>Perro</option>
                                <option value="Gato" <?php echo $mascota['especie'] == 'Gato' ? 'selected' : ''; ?>>Gato</option>
                                <option value="Ave" <?php echo $mascota['especie'] == 'Ave' ? 'selected' : ''; ?>>Ave</option>
                                <option value="Roedor" <?php echo $mascota['especie'] == 'Roedor' ? 'selected' : ''; ?>>Roedor</option>
                                <option value="Reptil" <?php echo $mascota['especie'] == 'Reptil' ? 'selected' : ''; ?>>Reptil</option>
                                <option value="Otro" <?php echo $mascota['especie'] == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                            </select>
                        </div>
                        
                        <div class="grupo-formulario">
                            <label for="raza">Raza:</label>
                            <select id="raza" name="raza" required>
                                <option value="">Cargando razas...</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- COLUMNA DERECHA -->
                    <div class="columna-derecha">
                        <div class="grupo-formulario">
                            <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                                   value="<?php echo htmlspecialchars($mascota['fecha_nacimiento']); ?>" 
                                   required onchange="calcularEdad()">
                            <div id="edad-calculada" class="edad-calculada">
                                Edad actual: <span id="edad-texto"><?php 
                                    $nacimiento = new DateTime($mascota['fecha_nacimiento']);
                                    $hoy = new DateTime();
                                    $diferencia = $hoy->diff($nacimiento);
                                    if ($diferencia->y > 0) {
                                        echo $diferencia->y . ' año' . ($diferencia->y != 1 ? 's' : '');
                                        if ($diferencia->m > 0) {
                                            echo ' ' . $diferencia->m . ' mes' . ($diferencia->m != 1 ? 'es' : '');
                                        }
                                    } else {
                                        echo $diferencia->m . ' mes' . ($diferencia->m != 1 ? 'es' : '');
                                    }
                                ?></span>
                            </div>
                        </div>
                        
                        <div class="grupo-formulario">
                            <label for="peso">Peso (kg):</label>
                            <input type="number" id="peso" name="peso" value="<?php echo htmlspecialchars($mascota['peso']); ?>" step="0.1" min="0.1" max="100" required>
                        </div>
                    </div>
                </div>
                
                <!-- BOTONES -->
                <div class="contenedor-botones">
                    <input type="submit" name="actualizar" value="Actualizar Mascota" class="btn btn-registrar">
                    <a href="../vista/consultarMas.php" class="btn btn-cancelar">Cancelar</a>
                </div>
            </form>
        </div>

        <script>
            // Razas por especie
            const razasPorEspecie = {
                'Perro': ['Labrador Retriever', 'Pastor Alemán', 'Bulldog Francés', 'Golden Retriever', 'Chihuahua', 'Poodle', 'Bulldog Inglés', 'Beagle', 'Rottweiler', 'Yorkshire Terrier', 'Boxer', 'Dálmata', 'Husky Siberiano', 'Doberman', 'Gran Danés', 'San Bernardo', 'Shih Tzu', 'Pug', 'Mestizo', 'Otra raza'],
                'Gato': ['Siamés', 'Persa', 'Maine Coon', 'Bengalí', 'Esfinge', 'Angora Turco', 'British Shorthair', 'Scottish Fold', 'Ragdoll', 'Siberiano', 'Azul Ruso', 'Birmano', 'Abisinio', 'Mestizo', 'Otra raza'],
                'Ave': ['Perico Australiano', 'Cacatúa', 'Guacamaya', 'Loro Africano Gris', 'Canario', 'Diamante Mandarín', 'Agapornis', 'Ninfa', 'Jilguero', 'Cotorra', 'Otra especie'],
                'Roedor': ['Hámster', 'Cobaya', 'Ratón Doméstico', 'Rata Doméstica', 'Chinchilla', 'Jerbo', 'Degú', 'Otra especie'],
                'Reptil': ['Iguana', 'Gecko Leopardo', 'Tortuga de Tierra', 'Tortuga de Agua', 'Serpiente de Maíz', 'Dragón Barbudo', 'Camaleón', 'Otra especie'],
                'Otro': ['Conejo', 'Erizo', 'Hurón', 'Pez', 'Tortuga', 'Otro']
            };

            function cargarRazas() {
                const especieSelect = document.getElementById('especie');
                const razaSelect = document.getElementById('raza');
                const especie = especieSelect.value;
                const razaActual = '<?php echo $mascota['raza']; ?>';
                
                razaSelect.innerHTML = '<option value="">Seleccione una raza</option>';
                
                if (especie && razasPorEspecie[especie]) {
                    razasPorEspecie[especie].forEach(raza => {
                        const option = document.createElement('option');
                        option.value = raza;
                        option.textContent = raza;
                        if (raza === razaActual) {
                            option.selected = true;
                        }
                        razaSelect.appendChild(option);
                    });
                }
            }

            function calcularEdad() {
                const fechaNacimiento = document.getElementById('fecha_nacimiento').value;
                const edadTexto = document.getElementById('edad-texto');
                
                if (fechaNacimiento) {
                    const nacimiento = new Date(fechaNacimiento);
                    const hoy = new Date();
                    
                    let años = hoy.getFullYear() - nacimiento.getFullYear();
                    let meses = hoy.getMonth() - nacimiento.getMonth();
                    
                    if (meses < 0) {
                        años--;
                        meses += 12;
                    }
                    
                    let textoEdad = '';
                    if (años > 0) {
                        textoEdad += `${años} año${años !== 1 ? 's' : ''}`;
                        if (meses > 0) {
                            textoEdad += ` y ${meses} mes${meses !== 1 ? 'es' : ''}`;
                        }
                    } else {
                        textoEdad = `${meses} mes${meses !== 1 ? 'es' : ''}`;
                    }
                    
                    edadTexto.textContent = textoEdad;
                }
            }

            function validarFormulario() {
                const fechaNacimiento = document.getElementById('fecha_nacimiento').value;
                const peso = parseFloat(document.getElementById('peso').value);
                
                // Validar que la fecha no sea futura
                const fechaNac = new Date(fechaNacimiento);
                const hoy = new Date();
                if (fechaNac > hoy) {
                    alert('La fecha de nacimiento no puede ser futura');
                    return false;
                }
                
                // Validar peso
                if (peso <= 0) {
                    alert('El peso debe ser mayor a 0');
                    return false;
                }
                
                return true;
            }

            // Cargar razas al iniciar
            document.addEventListener('DOMContentLoaded', function() {
                cargarRazas();
                // Establecer fecha máxima como hoy
                const fechaInput = document.getElementById('fecha_nacimiento');
                const hoy = new Date().toISOString().split('T')[0];
                fechaInput.max = hoy;
            });
        </script>
        <?php
    } else {
        echo "<div class='mensaje-error'>
                <h3>❌ Mascota no encontrada</h3>
                <p>No se encontró ninguna mascota con el ID proporcionado.</p>
                <a href='../vista/consultarMas.php' style='color:#0b3d91;'>← Volver a la lista de Mascotas</a>
              </div>";
    }
} else {
    echo "<div class='mensaje-error'>
            <h3>❌ ID no proporcionado</h3>
            <p>No se especificó el ID de la mascota a modificar.</p>
            <a href='../vista/consultarMas.php' style='color:#0b3d91;'>← Volver a la lista de Mascotas</a>
          </div>";
}

mysqli_close($conexion);
mostrarFooter();
?>