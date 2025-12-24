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
              <h6>Elige la pandilla a <em>Actualizar</em></h6>
            </div>

            <?php
            // Conectar a la base de datos
            include('assets/php/conexion.php');

          
            // Obtener todas las pandillas
            $sql  = "SELECT id_pandilla, nombre FROM pandillas";
            $result = $conn->query($sql);
            ?>
            <form id="contact" action="assets/php/updatePandilla.php" method="post">



              <div class="row">
                <div class="col-md-12">
                
                <select name="id_pandilla" id="id_pandilla" class="form-control1" onchange="cargarDatosPandilla(this.value)">
                    <option value="">Seleccione una pandilla</option>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_pandilla']; ?>"><?php echo $row['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>
                  </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="nombre" type="text" class="form-control" id="nombre" placeholder="Nombre de la pandilla" required="">
                  </fieldset>
                </div>
                
                <div class="col-md-12">
                  <fieldset>
                    <input name="descripcion" class="form-control" id="descripcion" placeholder="Descripción" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="lider" type="text" class="form-control" id="lider" placeholder="Líder" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="num_integrantes" type="number" class="form-control" id="num_integrantes" placeholder="Número de Integrantes" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="promedio_edad" type="number" class="form-control" id="promedio_edad" placeholder="Promedio de Edad" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="horario_reunion" type="datetime-local" class="form-control" id="horario_reunion" placeholder="Horario de Reunión" required="">
                  </fieldset>
                </div>
              
                <div class="col-md-12">
                  <fieldset>
                    <input name="direccion" type="text" class="form-control" id="direccion" placeholder="Dirección" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="lugar_reunion" type="text" class="form-control" id="lugar_reunion" placeholder="Lugar de Reunión" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="lat" type="text" class="form-control" id="lat" placeholder="Latitud" required="">
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <input name="lng" type="text" class="form-control" id="lng" placeholder="Longitud" required="">
                  </fieldset>
                </div>
                
                <div class="col-md-12">
                  <fieldset>
                   
                    <select name="zona" class="form-control1" id="zona" required="">
                      <option value="">Seleccione una zona</option>
                      <option value="norte">Norte</option>
                      <option value="sur">Sur</option>
                      <option value="este">Este</option>
                      <option value="oeste">Oeste</option>
                      <option value="centro">Centro</option>
                    </select>
                  </fieldset>
                </div>
                  <div class="col-md-12">
                   <fieldset>
                   
                    <select name="delitos" class="form-control1" id="delitos" required="">
                      <option value="">Seleccione los delitos</option>
                      <option value="robo">Robo</option>
                      <option value="vandalismo">Vandalismo</option>
                      <option value="tráfico">Tráfico</option>
                      <!-- Agrega más opciones según necesites -->
                    </select>
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                   
                    <select name="faltas" class="form-control1" id="faltas" required="">
                      <option value="">Seleccione el tipo de faltas</option>
                      <option value="menor">Menor</option>
                      <option value="moderada">Moderada</option>
                      <option value="grave">Grave</option>
                    </select>
                  </fieldset>
                </div>
                <div class="col-md-12">
                   <fieldset>
                   
                    <select name="peligrosidad" class="form-control1" id="peligrosidad" required="">
                      <option value="">Seleccione el nivel de peligrosidad</option>
                      <option value="baja">Baja</option>
                      <option value="media">Media</option>
                      <option value="alta">Alta</option>
                      </select>
                    </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <button type="submit" id="form-submit" class="button">Enviar</button>
                  </fieldset>
                </div>
              </div>
              
              <script>
              function cargarDatosPandilla(id) {
                  if (id === "") {
                      // Si no hay un ID seleccionado, limpia los campos
                      document.getElementById("nombre").value = '';
                      document.getElementById("descripcion").value = '';
                      document.getElementById("lider").value = '';
                      document.getElementById("num_integrantes").value = '';
                      document.getElementById("promedio_edad").value = '';
                      document.getElementById("horario_reunion").value = '';
                      document.getElementById("direccion").value = '';
                      document.getElementById("lugar_reunion").value = '';
                      document.getElementById("lat").value = '';
                      document.getElementById("lng").value = '';
                      document.getElementById("zona").value = '';
                      document.getElementById("delitos").value = '';
                      document.getElementById("faltas").value = '';
                      document.getElementById("peligrosidad").value = '';
                      return;
                  }
                  fetch(`obtenerPandilla.php?id=${id}`)
                      .then(response => {
                          if (!response.ok) {
                              throw new Error('Network response was not ok');
                          }
                          return response.json();
                      })
                      .then(data => {
                          if (data) {
                              document.getElementById("nombre").value = data.nombre;
                              document.getElementById("descripcion").value = data.descripcion;
                              document.getElementById("lider").value = data.lider;
                              document.getElementById("num_integrantes").value = data.num_integrantes;
                              document.getElementById("promedio_edad").value = data.promedio_edad;
                              document.getElementById("horario_reunion").value = data.horario_reunion; // Asegúrate de que esté en formato adecuado
                              document.getElementById("direccion").value = data.direccion;
                              document.getElementById("lugar_reunion").value = data.lugar_reunion;
                              document.getElementById("lat").value = data.lat;
                              document.getElementById("lng").value = data.lng;
                              document.getElementById("zona").value = data.zona;
                              document.getElementById("delitos").value = data.delitos;
                              document.getElementById("faltas").value = data.faltas;
                              document.getElementById("peligrosidad").value = data.peligrosidad;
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
