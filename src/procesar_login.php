<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli('localhost', 'root', '', 'healthyhubb');

    if ($conn->connect_error) {
        die("Error al conectar con la base de datos: " . $conn->connect_error);
    }

    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Consulta para obtener la información del usuario
    $sql = "SELECT id, role, contrasena FROM users WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result === false) {
        echo "Error en la consulta preparada: " . $stmt->error;
        exit();
    }

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_id = $row['id'];
        $user_role = $row['role'];
        $hashed_password = $row['contrasena'];

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $user_role;

            // Redirigir según el tipo de usuario
            if ($user_role === 'paciente') {
                header("Location: homeCl.php");
                exit();
            } elseif ($user_role === 'doctor')  
            {
                // Consultar el ID del doctor
                $doctor_sql = "SELECT doctor_id FROM doctors WHERE doctor_id = ?";
                $doctor_stmt = $conn->prepare($doctor_sql);
                $doctor_stmt->bind_param("i", $user_id);
                $doctor_stmt->execute();
                $doctor_result = $doctor_stmt->get_result();

                if ($doctor_result === false) {
                    echo "Error en la consulta del doctor: " . $doctor_stmt->error;
                    exit();
                }

                if ($doctor_result->num_rows > 0) {
                    $doctor_row = $doctor_result->fetch_assoc();
                    $_SESSION['doctor_id'] = $doctor_row['doctor_id'];
                    header("Location: homeDr.php");
                    exit();
                } else {
                    echo "Doctor ID no encontrado para este usuario.";
                    exit();
                }
            } else {
                echo "Tipo de usuario no reconocido.";
                exit();
            }
        } else {
            echo "Contraseña incorrecta";
        }
    } else {
        echo "No existe este usuario";
    }

    $stmt->close();
    $conn->close();
}
?>
