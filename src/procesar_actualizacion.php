<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Establecer la conexión a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'healthyhubb');

    // Verificar la conexión
    if ($conn->connect_error) {
        die("Error connecting to the database: " . $conn->connect_error);
    }

    // Obtener el ID de usuario de la sesión
    $user_id = $_SESSION['user_id'];

    // Obtener datos del formulario
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $WRcomments = $_POST['WRcomments'];
    $created_at = $_POST['created_at'];

    // Actualizar la información en la base de datos
    $sql = "INSERT INTO WR_user (user_id, height, weight, WRcomments, created_at) 
            VALUES (?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE 
            height = VALUES(height), 
            weight = VALUES(weight), 
            WRcomments = VALUES(WRcomments), 
            created_at = VALUES(created_at)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idsss", $user_id, $height, $weight, $WRcomments, $created_at);

    if ($stmt->execute()) {

        //  ID último registro 
        $wr_id = $stmt->insert_id;

        // Calcular el BMI 
        $bmi = ($weight / ($height * $height));

        // Actualizar campo 'bmi' base de datos
        $update_bmi_sql = "UPDATE WR_user SET bmi = ? WHERE user_id = ? AND id = ?";
        $stmt_update_bmi = $conn->prepare($update_bmi_sql);
        $stmt_update_bmi->bind_param("dii", $bmi, $user_id, $wr_id);

        if ($stmt_update_bmi->execute())
         {
            // Redirigir a la pág
            header("Location: profile_user.php");
            exit();
        } else {
            echo "Error updating BMI: " . $stmt_update_bmi->error;
        }
    } else {
        echo "Error updating information: " . $stmt->error;
    }

    $stmt->close();
    $stmt_update_bmi->close();
    $conn->close();    
}
?>
