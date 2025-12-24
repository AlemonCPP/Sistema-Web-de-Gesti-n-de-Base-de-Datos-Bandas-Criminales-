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

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualizar Contraseña</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-grad-school.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">
</head>
<body>
<header class="main-header clearfix" role="header">
    <div class="logo">
      <a href="#"><em>Vigilancia</em> SLP</a>
    </div>
    <a href="#menu" class="menu-link"><i class="fa fa-bars"></i></a>
    <nav id="menu" class="main-nav" role="navigation">
      <ul class="main-menu">
        <li><a href="configuracion.php">Configuracion</a></li>
      </ul>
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
              <h6>Actualizar <em>Contraseña</em></h6>
            </div>
            <form id="contact" action="assets/php/actualizarPassword.php" method="post">
              <div class="row">
                <div class="col-md-12">
                  <fieldset>
                    <!-- Campo usuario deshabilitado -->
                    <input name="usuario" type="text" class="form-control" id="usuario" value="<?php echo $username; ?>" readonly>
                  </fieldset>
                </div>
                
                <div class="col-md-12">
                  <fieldset>
                    <!-- Campo para ingresar nueva contraseña -->
                    <input name="password" type="password" class="form-control" id="password" placeholder="Nueva contraseña" required="">
                  </fieldset>
                </div>
                 
                <div class="col-md-12">
                  <fieldset>
                    <button type="submit" id="form-submit" class="button">Actualizar</button>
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
<?php
if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'success') {
    echo "<script>alert('Actualizacion Correcta A la base de datos');</script>";
}
?>
<style>
    /* Estilo personalizado */
    .form-control {
        background-color: transparent;
        color: #000;
        border: 1px solid #000;
        border-radius: 0;
        padding: 10px 15px;
        margin-bottom: 15px;
        width: 100%;
    }
</style>

<footer>
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <p><i class="fa fa-copyright"></i> Vigilancia SLP | Design: <a href="https://templatemo.com" target="_blank">182883</a></p>
        </div>
      </div>
    </div>
</footer>
</body>
</html>
