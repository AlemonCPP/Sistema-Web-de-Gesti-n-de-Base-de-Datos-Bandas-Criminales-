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
        <li><a href="actualizarUsuario.php">Actualizar Datos</a></li>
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
              <h6>Registrar nuevos <em>Usuarios</em></h6>
            </div>
            <form id="contact" action="assets/php/insertarUsuarios.php" method="post">



              <div class="row">
                <div class="col-md-12">
                  <fieldset>
                    <input name="usuario" type="text" class="form-control" id="usuario" placeholder="usuario" required="">
                  </fieldset>
                </div>
                
                <div class="col-md-12">
                  <fieldset>
                    <input name="password" class="form-control" id="password" placeholder="password" required="">
                  </fieldset>
                </div>
                 <div class="col-md-12">
                  <fieldset>
                   
                    <select name="rol" class="form-control1" id="rol" required="">
                      <option value="">Rol</option>
                      <option value="0">Consultor</option>
                     
                    </select>
                  </fieldset>
                </div>
                <div class="col-md-12">
                  <fieldset>
                    <button type="submit" id="form-submit" class="button">Enviar</button>
                  </fieldset>
                </div>
              </div>
             
            </form>
          </div>
        </div>
      </div>
    </div>
    <br><br><br><br><br><br><br><br>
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
          <p><i class="fa fa-copyright"></i> Vigilancia SLP 
          
           | Design: <a href="#" rel="sponsored" target="_parent">182883</a></p>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
