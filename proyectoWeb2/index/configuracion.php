<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Configuración</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-grad-school.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">

    <script>
        // Función para mostrar mensaje de advertencia
        function showNoPermissionMessage() {
            alert("No tienes permiso para esta acción");
        }
    </script>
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
       
        <li class="has-submenu"><a href="#section2">Generar Reportes</a>
          <ul class="sub-menu">
            <li><a href="generarPdfPandillas.php">Pandillas</a></li>
            <li><a href="generarPdfIntegrante.php">Integrantes</a></li>

          </ul>
        </li>

        <!-- Deshabilitar "Nuevo Registro" y sus acciones si tipo == 0 -->
        <li class="has-submenu">
    <a href="#section6">captura informacion</a>
    <ul class="sub-menu">
        <li><a href="insertP.php">Pandillas</a></li>
        <li><a href="insertI.php">Integrantes</a></li>
        <?php if ($tipo == 0): ?>
            <li><a href="javascript:void(0);" onclick="showNoPermissionMessage()">Usuarios</a></li>
        <?php else: ?>
            <li><a href="insertU.php">Usuarios</a></li>
        <?php endif; ?>
    </ul>
</li>


        <!-- Deshabilitar "Actualizar Registro" y sus acciones si tipo == 0 -->
     
      </ul>
    </nav>
</header>

<section class="section main-banner" id="top" data-section="section1">
    <video autoplay muted loop id="bg-video">
        <source src="assets/images/course-video.mp4" type="video/mp4" />
    </video>

    <div class="video-overlay header-text">
        <div class="caption">
            <h6>Bienvenido <?php echo htmlspecialchars($username); ?></h6>
            <h2><em>Rol:</em> <?php echo $rol; ?></h2>
            <div class="main-button">
                <div class="scroll-to-section"><a href="assets/php/logout.php<?php  ?>/logout.php">Cerrar Sesión</a></div>
            </div>
        </div>
    </div>
</section>


</body>
</html>
