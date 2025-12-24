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
            $sql  = "SELECT id_integrante, nombre FROM integrantes";
            $result = $conn->query($sql);
            $sql2="SELECT id_pandilla, nombre FROM pandillas";
            $result2 = $conn->query($sql2);
            ?>
            <form id="contact" action="assets/php/updateIntegrante.php" method="post">



              <div class="row">
                <div class="col-md-12">
                
                <select name="id_integrante" id="id_integrante" class="form-control1" onchange="cargarDatosPandilla(this.value)">
                    <option value="">Seleccione un Integrante</option>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_integrante']; ?>"><?php echo $row['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>
                  </div>
                <div class="col-md-12">
                <fieldset>
                    <!-- Select para elegir la pandilla -->
                    <select name="id_pandilla" class="form-control1" id="id_pandilla" required="">
                        <option value="">Seleccione una pandilla</option>
                        <?php
                        if ($result2->num_rows > 0) {
                            while ($row = $result2->fetch_assoc()) {
                                echo "<option value='" . $row['id_pandilla'] . "'>" . $row['nombre'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </fieldset>
            </div>

            <!-- Campos adicionales para el formulario de integrantes -->
            <div class="col-md-12">
                <fieldset>
                    <input name="nombre" type="text" class="form-control1" id="nombre" placeholder="Nombre del integrante" required="" >
                </fieldset>
            </div>
            <div class="col-md-12">
                <fieldset>
                    <input name="alias" type="text" class="form-control1" id="alias" placeholder="Alias" required="">
                </fieldset>
            </div>
            <div class="col-md-12">
                <fieldset>
                    <select name="delitos" class="form-control1" id="delitos" required="">
                        <option value="">Seleccione los delitos</option>
                        <option value="robo">Robo</option>
                        <option value="vandalismo">Vandalismo</option>
                        <option value="tráfico">Tráfico</option>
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
                    <input name="url" type="text" class="form-control1" id="url" placeholder="URL del perfil (opcional)">
                </fieldset>
            </div>
            <div class="col-md-12">
                <fieldset>
                    <input name="direccion" type="text" class="form-control1" id="direccion" placeholder="Dirección" required="">
                </fieldset>
            </div>
            <div class="col-md-12">
                <fieldset>
                    <button type="submit" class="button" id="form-submit">Actualizar Integrante</button>
                </fieldset>
            </div>
              </div>
              
              <script>
              function cargarDatosPandilla(id) {
                  if (id === "") {
                      // Si no hay un ID seleccionado, limpia los campos
                      document.getElementById("id_pandilla").value = '';
                      document.getElementById("nombre").value = '';
                      document.getElementById("alias").value = '';
                      document.getElementById("delitos").value = '';
                      document.getElementById("faltas").value = '';
                      document.getElementById("url").value = '';
                      document.getElementById("direccion").value = '';
                  
                      return;
                  }
                  fetch(`obtenerIntegrante.php?id=${id}`)
                      .then(response => {
                          if (!response.ok) {
                              throw new Error('Network response was not ok');
                          }
                          return response.json();
                      })
                      .then(data => {
                          if (data) {
                            document.getElementById("id_pandilla").value =data.id_p;
                            document.getElementById("nombre").value = data.nombre;
                            document.getElementById("alias").value = data.alias;
                            document.getElementById("delitos").value = data.delitos;
                            document.getElementById("faltas").value = data.faltas;
                            document.getElementById("url").value = data.url;
                            document.getElementById("direccion").value = data.direccion;
                  
                          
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
