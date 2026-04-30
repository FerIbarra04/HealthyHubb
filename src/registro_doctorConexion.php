<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}

$correo = $conn->real_escape_string($_POST['correo']);
$contrasena = $_POST['contrasena'];
$cedula_profesional = $_POST['cedula_profesional'];
$confirm_password = $_POST['confirm_password'];
$additional_info = $_POST['additional_info']; 

// checar que sean igual
if ($contrasena !== $confirm_password) {
    die("Error: Password and confirm password do not match.");
}

$role = 'doctor';

$created_at = date("Y-m-d H:i:s");
$active = 1;

// Encriptar la contraseña
$hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

$sql_insert_users = "INSERT INTO users (role, correo, contrasena, cedula_profesional, created_at, active) VALUES (?, ?, ?, ?, ?, ?)";
$stmt_users = $conn->prepare($sql_insert_users);

if ($stmt_users) {
    $stmt_users->bind_param("sssssi", $role, $correo, $hashed_password, $cedula_profesional, $created_at, $active);

    if ($stmt_users->execute()) {
        $user_id = $stmt_users->insert_id;

        // Obtener el nombre del doctor
        $doctor_name = $_POST['doctor_name'];

        // Guardar el nombre del doctor en la sesión
        $_SESSION['doctor_name'] = $doctor_name;
        
        // Guardar el ID del doctor en la sesión
        $_SESSION['doctor_id'] = $user_id;

        $sql_insert_doctors = "INSERT INTO doctors (doctor_id, doctor_name, additional_info, created_at) VALUES (?, ?, ?, ?)";
        $stmt_doctors = $conn->prepare($sql_insert_doctors);

        if ($stmt_doctors) {
            $stmt_doctors->bind_param("isss", $user_id, $doctor_name, $additional_info, $created_at);

            if ($stmt_doctors->execute()) {

                // Redirigir a la página de inicio del doctor
                header("Location: homeDr.php");
                exit();

            } else {
                echo "Error al insertar información del doctor: " . $stmt_doctors->error;
            }

            $stmt_doctors->close();
        }
    }
}

$stmt_users->close();
$conn->close();
?>


