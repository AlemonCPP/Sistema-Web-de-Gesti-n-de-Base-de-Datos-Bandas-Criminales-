<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualizar Registro</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-grad-school.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">


</head>
<body>
<?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (isset($_SESSION['username']) && isset($_SESSION['tipo'])) {
    $username = $_SESSION['username'];
    $tipo = $_SESSION['tipo'];
    $rol = ($tipo == 0) ? "Consultor" : "Administrador";
} else {
    // Si no ha iniciado sesión, redirige a la página de inicio de sesión
    header("Location: /proyectoWeb2/login.php");
    exit();
}
?>

<header class="main-header clearfix" role="header">
    <div class="logo">
      <a href="#"><em>Vigilancia</em> SLP</a>
    </div>
    <a href="#menu" class="menu-link"><i class="fa fa-bars"></i></a>
    <nav id="menu" class="main-nav" role="navigation">
      <ul class="main-menu">
        <li><a href="indexAdmin.html">Inicio</a></li>
        <li class=""><a href="configuracion.php">Configuracion</a>
        

        </li>
    </nav>
</header>


<section class="section coming-soon" data-section="section3">
    <div class="container">
      <div class="row">
        <div class="col-md-7 col-xs-12">
          <div class="col-md-6">
            <img src="assets/images/ciberseguridad.png" alt="">
          </div>
        </div>
        <div class="col-md-5">
          <div class="right-content">
            <div class="top-content">
              <h6>Elige la identificacion a <em>Actualizar</em></h6>
            </div>

            <?php
            // Conectar a la base de datos
            include('assets/php/conexion.php');

          
            // Obtener todas las pandillas
            $sql = "SELECT id_integrante, nombre FROM integrantes";
            $result = $conn->query($sql);
         
            ?>
            <form id="contact" action="assets/php/updateIdentificacion.php" method="post">



              <div class="row">
                <div class="col-md-12">
                
                <select name="id_integrante" id="id_integrante" class="form-control1" onchange="cargarDatosPandilla(this.value)">
                    <option value="">Seleccione un Integrante</option>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_integrante']; ?>"><?php echo $row['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>
                  </div>
                

            <!-- Campos adicionales para el formulario de integrantes -->
            <div class="col-md-12">
                <fieldset>
                    <input name="fecha_nacimiento" type="datetime-local" class="form-control" id="fecha_nacimiento" placeholder="Fecha de Nacimiento" required="">
                  </fieldset>

            </div>
            <div class="col-md-12">
                <fieldset>
                    <input name="edad" type="text" class="form-control1" id="edad" placeholder="Edad" required="">
                </fieldset>
            </div>
            <div class="col-md-12">
                <fieldset>
                    <input name="sexo" type="text" class="form-control1" id="sexo" placeholder="Sexo" required="">
                </fieldset>     
             </div>
            <div class="col-md-12">
               <fieldset>
                    <input name="telefono" type="text" class="form-control1" id="telefono" placeholder="Telefono" required="">
                </fieldset> 
            </div>
            <div class="col-md-12">
                <fieldset>
                    <input name="estado_civil" type="text" class="form-control1" id="estado_civil" placeholder="Estado Civil">
                </fieldset>
            </div>
            
            <div class="col-md-12">
                <fieldset>
                    <button type="submit" class="button" id="form-submit">Actualizar Identificacion</button>
                </fieldset>
            </div>
              </div>
              
              <script>
              function cargarDatosPandilla(id) {
                  if (id === "") {
                      // Si no hay un ID seleccionado, limpia los campos
                      
                      document.getElementById("fecha_nacimiento").value = '';
                      document.getElementById("edad").value = '';
                      document.getElementById("sexo").value = '';
                      document.getElementById("telefono").value = '';
                      document.getElementById("estado_civil").value = '';
                     
                  
                      return;
                  }
                  fetch(`obtenerIdentificacion.php?id=${id}`)
                      .then(response => {
                          if (!response.ok) {
                              throw new Error('Network response was not ok');
                          }
                          return response.json();
                      })
                      .then(data => {
                          if (data) {

                              document.getElementById("fecha_nacimiento").value = data.fecha_nacimiento;
                              document.getElementById("edad").value = data.edad;
                              document.getElementById("sexo").value = data.sexo;
                              document.getElementById("telefono").value = data.telefono;
                              document.getElementById("estado_civil").value = data.estado_civil;
                     
                          }
                      })
                      .catch(error => console.error("Error:", error));
              }
              </script>

            </form>
          </div>
        </div>
      </div>
    </div>
</section>
 <style>
        /* Estilo para los campos de entrada de texto y selects */
        .form-control1 {
            background-color: transparent;
            color: #fff;
            border: 1px solid #fff;
            border-radius: 0;
            padding: 10px 15px;
            margin-bottom: 15px;
            width: 335px;
        }

        /* Estilo adicional para selects */
        select.form-control1 {
          color: orange;
          font: bold;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: transparent;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M7 10l5 5 5-5z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }
    </style>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <p><i class="fa fa-copyright"></i> Copyright 2020 by Grad School  
          
           | Design: <a href="https://templatemo.com" rel="sponsored" target="_parent">TemplateMo</a></p>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
