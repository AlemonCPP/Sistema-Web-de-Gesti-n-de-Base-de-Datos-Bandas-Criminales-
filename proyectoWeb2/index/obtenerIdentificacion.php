  <?php
            
            include('assets/php/conexion.php'); // Asegúrate de que la conexión a la base de datos esté incluida

            $id = $_GET['id'];
            $query = "SELECT * FROM identificaciones WHERE id_integrante = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();

            echo json_encode($data);

            $stmt->close();
            $conn->close();
            ?>