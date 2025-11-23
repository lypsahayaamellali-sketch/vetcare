<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Empleados - Supreme Vet Care</title>
  <link rel="stylesheet" href="css/estilos_index.css">
  <link rel="stylesheet" href="css/consultarEmp.css">
  <script src="https://kit.fontawesome.com/3697b8634a.js" crossorigin="anonymous"></script>
</head>
<body>
  <!-- ENCABEZADO -->
  <header class="encabezado">
    <div class="contenedor-logo">
      <img src="imagenes/logo1.png" alt="Logo Supreme Vet Care" class="logo">
      <h1>Gestión de Empleados</h1>
    </div>
  </header>

  <!-- BARRA DE NAVEGACIÓN -->
  <nav class="barra-navegacion">
    <ul>
      <li><a href="perfilAdmin.html"><i class="fas fa-home"></i> Inicio</a></li>
      <li><a href="iniciarSesion.html"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
    </ul>
  </nav>

  <!-- CONTENIDO -->
  <main class="contenido">
    <!-- Encabezado con título y botones a la derecha -->
    <div class="encabezado-seccion">
      <h2>Empleados Registrados</h2>
      <div class="contenedor-botones-superiores">
        <a href="agregarEmpleado.html" class="btn btn-primary">
          <i class="fas fa-user-plus"></i> Agregar Empleado
        </a>
       
        </a>
      
        </a>
      </div>
    </div>
    
    <!-- Aquí se insertará la tabla desde PHP -->
    <div id="tabla-empleados">
        <?php include '../modelo/consultarEmp_db.php'; ?>
    </div>

    <!-- Botón inferior para regresar -->
    <div class="contenedor-boton-inferior">
      <a href="perfilAdmin.html" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Regresar al Inicio
      </a>
    </div>
  </main>

  <!-- PIE DE PÁGINA -->
<?php require "footer.php"; ?>
</body>
</html>