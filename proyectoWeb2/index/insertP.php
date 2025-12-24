<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nuevo Registro</title>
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
       
        <li class=""><a href="configuracion.php">Configuracion</a>
        

        </li>
    </nav>
</header>


<section class="section coming-soon" data-section="section3">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="right-content">
                    <div class="top-content">
                        <h6>Registrar nuevas <em>Pandillas</em></h6>
                    </div>
                    <!-- Unificar el formulario -->
                    <form id="contact" action="assets/php/insertarPandilla.php" method="post">
                        <!-- Checkboxes de delitos -->
                        <div id="checkbox-section">
                            <h6>Selecciona los delitos:</h6>
                            <label><input type="checkbox" name="delitos[]" value="1"> Robo a persona</label>
                            <label><input type="checkbox" name="delitos[]" value="2"> Robo a vehículo</label>
                            <label><input type="checkbox" name="delitos[]" value="3"> Robo a habitación</label>
                            <label><input type="checkbox" name="delitos[]" value="4"> Robo a comercio</label>
                            <label><input type="checkbox" name="delitos[]" value="5"> Robo a casa habitación</label>
                            <label><input type="checkbox" name="delitos[]" value="6"> Robo a repartidores</label>
                            <label><input type="checkbox" name="delitos[]" value="7"> Narcomenudeo</label>
                            <label><input type="checkbox" name="delitos[]" value="8"> Homicidio</label>
                            <label><input type="checkbox" name="delitos[]" value="9"> Extorsiones</label>
                            <label><input type="checkbox" name="delitos[]" value="10"> Daños</label>

                            <h6>Selecciona las faltas:</h6>
                            <label><input type="checkbox" name="faltas[]" value="1"> Tomar en la vía pública</label>
                            <label><input type="checkbox" name="faltas[]" value="2"> Riñas</label>
                            <label><input type="checkbox" name="faltas[]" value="3"> Consumo de drogas</label>
                            <label><input type="checkbox" name="faltas[]" value="4"> Daños</label>
                            <label><input type="checkbox" name="faltas[]" value="5"> Escandalizar</label>
                        </div>
                        <!-- Campos de texto -->
                        <div class="col-md-12" style="margin-top: 20px;">
                            <fieldset>
                                <input name="nombre" type="text" class="form-control" id="nombre" placeholder="Nombre de la pandilla" required="">
                            </fieldset>
                        </div>
                        <div class="col-md-12">
                            <fieldset>
                                <input name="descripcion" type="text" class="form-control" id="descripcion" placeholder="Descripción" required="">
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
                                <input name="horario_reunion" type="datetime-local" class="form-control" id="horario_reunion" required="">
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
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'success') {
    echo "<script>alert('Captura Correcta A la base de datos');</script>";
}
?>

 <style>
  /* Estilo para contenedor */
#checkbox-section {
  background-color: rgba(255, 255, 255, 0.1);
  padding: 15px;
  border-radius: 8px;
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
}

/* Estilo de los checkboxes */
#checkbox-section label {
  display: flex;
  align-items: center;
  font-size: 16px;
  color: #fff;
  margin-bottom: 10px;
  cursor: pointer;
}

#checkbox-section input[type="checkbox"] {
  appearance: none;
  width: 20px;
  height: 20px;
  margin-right: 10px;
  border: 2px solid #fff;
  border-radius: 4px;
  background-color: transparent;
  transition: all 0.3s ease;
}

#checkbox-section input[type="checkbox"]:checked {
  background-color: #3498db;
  border-color: #3498db;
}

#checkbox-section input[type="checkbox"]:checked:before {
  content: "✓";
  color: #fff;
  font-weight: bold;
  display: block;
  text-align: center;
  line-height: 20px;
}

/* Títulos */
#checkbox-section h6 {
  color: #fff;
  font-size: 18px;
  margin-bottom: 10px;
}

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
          <p><i class="fa fa-copyright"></i> Vigilancia SLP
          
           | Design: <a href="https://templatemo.com" rel="sponsored" target="_parent">182883</a></p>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
