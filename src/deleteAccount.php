<?php
session_start();

// conexión 
$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

$row = [];

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];


    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_delete'])) {
        $delete_info_sql = "DELETE FROM user_information WHERE user_id = ?";
        $delete_info_stmt = $conn->prepare($delete_info_sql);

        if ($delete_info_stmt) {
            $delete_info_stmt->bind_param("i", $user_id);

            if (!$delete_info_stmt->execute()) {
                die("Error eliminando información de usuario: " . $delete_info_stmt->error);
            }
        } else {
            die("Error preparando la consulta para eliminar información de usuario: " . $conn->error);
        }

        $delete_user_sql = "DELETE FROM users WHERE id = ?";
        $delete_user_stmt = $conn->prepare($delete_user_sql);

        if ($delete_user_stmt) {
            $delete_user_stmt->bind_param("i", $user_id);

            if (!$delete_user_stmt->execute()) {
                die("Error eliminando usuario: " . $delete_user_stmt->error);
            }

            // Eliminación exitosa
            $_SESSION['delete_success_message'] = "Tu cuenta se ha eliminado con éxito.";
            
            // Redirigir a index.html si borra la cuenta
            header("Location: index.html");
            exit();
        } else {
            die("Error preparando la consulta para eliminar usuario: " . $conn->error);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Confirmar Eliminación de Cuenta</title>
</head>
<body>
    <h1>Confirmar Eliminación de Cuenta</h1>
    <p>¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.</p>
    
    <form method="post" action="">
        <input type="submit" name="confirm_delete" value="Confirmar Eliminación">
    </form>
</body>
</html>
