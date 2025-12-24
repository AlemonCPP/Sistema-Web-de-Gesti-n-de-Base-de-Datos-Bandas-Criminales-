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
              <h6>Generar Reportes de <em>Pandillas</em></h6>
            </div>
           <form id="contact" action="assets/php/generar_pdf.php" method="post">
          <!-- Campo de fecha -->
          <div class="col-md-12">
            <fieldset>
              <label for="fecha" style="color: white;">Fecha:</label>
              <input type="date" name="fecha" id="fecha" class="form-control1">
            </fieldset>
          </div>

          <!-- Selector de orden -->
          <div class="col-md-12">
            <fieldset>
              <label for="ordenar_por" style="color: white;">Ordenar por:</label>
              <select name="ordenar_por" class="form-control1" id="ordenar_por" onchange="mostrarOpcionesFiltro()" required>
                <option value="">Seleccione una opción</option>
                <option value="delito">Delito</option>
                <option value="falta">Falta</option>
                <option value="peligrosidad">Peligrosidad</option>
              </select>
            </fieldset>
          </div>

          <!-- Filtros dinámicos -->
          <div id="opciones_filtro_delito" class="col-md-12" style="display: none;">
            <fieldset>
              <label for="delito" style="color: white;">Seleccione un Delito:</label>
              <select name="delito" class="form-control1" id="delito">
                <option value="">Seleccione un delito</option>
                <option value="1">Robo a persona</option>
                <option value="2">Robo a vehículo</option>
                <option value="3">Robo a habitación</option>
                <option value="4">Robo a comercio</option>
                <option value="5">Robo a casa habitacion</option>
                <option value="6">Robo a repartidores</option>
                <option value="7">Narcomenudeo</option>
                <option value="8">Homicidio</option>
                <option value="9">Extorsiones</option>
                <option value="9">Daños</option>


              </select>
            </fieldset>
          </div>

          <div id="opciones_filtro_falta" class="col-md-12" style="display: none;">
            <fieldset>
              <label for="falta" style="color: white;">Seleccione una Falta:</label>
              <select name="falta" class="form-control1" id="falta">
                <option value="">Seleccione una falta</option>
                <option value="1">Tomar en la vía pública</option>
                <option value="2">Riñas</option>
                <option value="3">Consumo de drogas</option>
                <option value="4">Daños</option>
                <option value="5">Escandalizar</option>
              </select>
            </fieldset>
          </div>

          <div id="opciones_filtro_peligrosidad" class="col-md-12" style="display: none;">
            <fieldset>
              <label for="nivel_peligrosidad" style="color: white;">Seleccione Nivel de Peligrosidad:</label>
              <select name="nivel_peligrosidad" class="form-control1" id="nivel_peligrosidad">
                <option value="">Seleccione nivel de peligrosidad</option>
                <option value="baja">Baja</option>
                <option value="media">Media</option>
                <option value="alta">Alta</option>
              </select>
            </fieldset>
          </div>

          <!-- Botón para generar el PDF -->
          <div class="col-md-12">
            <fieldset>
              <button type="submit" id="generar-btn" class="button">Generar PDF</button>
            </fieldset>
          </div>
        </form>

        <!-- Script para mostrar/ocultar filtros dinámicamente -->
        <script>
          function mostrarOpcionesFiltro() {
            const ordenarPor = document.getElementById("ordenar_por").value;
            const filtroDelito = document.getElementById("opciones_filtro_delito");
            const filtroFalta = document.getElementById("opciones_filtro_falta");
            const filtroPeligrosidad = document.getElementById("opciones_filtro_peligrosidad");

            // Oculta todos los filtros al inicio
            filtroDelito.style.display = "none";
            filtroFalta.style.display = "none";
            filtroPeligrosidad.style.display = "none";

            // Muestra el filtro correspondiente según la selección
            if (ordenarPor === "delito") {
              filtroDelito.style.display = "block";
            } else if (ordenarPor === "falta") {
              filtroFalta.style.display = "block";
            } else if (ordenarPor === "peligrosidad") {
              filtroPeligrosidad.style.display = "block";
            }
          }
        </script>

        <!-- Estilo para los campos -->
        <style>
          .form-control1 {
            background-color: transparent;
            color: #fff;
            border: 1px solid #fff;
            border-radius: 0;
            padding: 10px 15px;
            margin-bottom: 15px;
            width: 100%;
          }
          select.form-control1 {
            color: orange;
            font-weight: bold;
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

          </div>
        </div>
      </div>
    </div>
    <div class="container2">
      <p>El reporte se generara el Breve</p>
      <br><br><br><br><br><br>
    </div>
</section>
 <style>
  .conteiner2{
    margin-bottom: 200px;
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
          <p><i class="fa fa-copyright"></i> Copyright 2020 by Grad School  
          
           | Design: <a href="https://templatemo.com" rel="sponsored" target="_parent">TemplateMo</a></p>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
