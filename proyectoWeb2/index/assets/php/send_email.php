<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'C:/xampp/htdocs/proyectoWeb2/index/vendor/PHPMailer-master/src/Exception.php';
require 'C:/xampp/htdocs/proyectoWeb2/index/vendor/PHPMailer-master/src/PHPMailer.php';
require 'C:/xampp/htdocs/proyectoWeb2/index/vendor/PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);
    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'seguridadslp58@gmail.com';
        $mail->Password = '19cP05394'; // Usa la contraseña de aplicación
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Configuración del correo
        $mail->setFrom($email, $name);
        $mail->addAddress('seguridadslp58@gmail.com'); // Correo donde quieres recibir los mensajes
        $mail->isHTML(false);
        $mail->Subject = "Nuevo mensaje de contacto";
        $mail->Body = "Nombre: $name\nEmail: $email\n\nMensaje:\n$message";

        $mail->send();
        echo "Mensaje enviado correctamente.";
    } catch (Exception $e) {
        echo "Hubo un error al enviar el mensaje. Error: {$mail->ErrorInfo}";
    }
}
?>
