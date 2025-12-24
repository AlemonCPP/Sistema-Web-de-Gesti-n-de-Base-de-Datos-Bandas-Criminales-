
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>

	<link rel="stylesheet" href="index/assets/css/login.css"> 
</head>
<body>
	<div class="box" id="box">
		<form action="" method="POST">
		<?php
				session_start();
		include('index/assets/php/conexion.php');

		$error_message = ""; // Mensaje de error vacío por defecto

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
		    $username = $_POST['username'];
		    $password = $_POST['password'];

		    // Consulta para verificar el usuario, contraseña y tipo
		    $sql = "SELECT tipo FROM usuarios WHERE usuario = ? AND password = ?";
		    $stmt = $conn->prepare($sql);
		    $stmt->bind_param("ss", $username, $password);
		    $stmt->execute();
		    $result = $stmt->get_result();

		    if ($result->num_rows == 1) {
		        $row = $result->fetch_assoc();
		        $_SESSION['username'] = $username;
		        $_SESSION['tipo'] = $row['tipo']; // Guarda el tipo de usuario en la sesión

		        // Redirigir basado en el valor de 'tipo'
		        if ($row['tipo'] == 0) {
		            header("Location: /proyectoWeb2/index/configuracion.php");
		        } else {
		            header("Location: /proyectoWeb2/index/configuracion.php");
		        }
		        exit();
		    } else {
		        $error_message = "Usuario o contraseña incorrectos";
		    }

		    $stmt->close();
		    $conn->close();
		}
?>

			<h2>Login</h2>
			

		<div class="inputBox">
			<input type="text" name="username">
			<span>Username</span>
			<i></i>
		</div>
		<div class="inputBox">
			<input type="password" name="password" >
			<span>Password</span>
			<i></i>
		</div>
		
		<input type="submit" value="Login">

			<button type="button" class="ciudadano" onclick="window.location.href='index/index.html'">Entrar como ciudadano</button>
			<?php if (!empty($error_message)): ?>
				<div class="error-message">
					<p><?php echo $error_message; ?></p>
				</div>
			<?php endif; ?>
		</form>


	</div>


<style>
	.error-message {
		color: red;
		font-weight: bold;
		margin-top: 10px;
		text-align: center;
	}
</style>

<script type="text/javascript"></script>
</body>
</html>
