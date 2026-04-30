<?php
$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}

$correo = $conn->real_escape_string($_POST['correo']);
$contrasena = $_POST['contrasena'];
$confirm_password = $_POST['confirm_password'];

// checar contrasena que este igual
if ($contrasena !== $confirm_password) {
    die("Error: Password and confirm password do not match.");
}

$role = 'paciente';

$sql = "SELECT MAX(id) as max_id FROM users WHERE role = 'doctor'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $max_id = $row['max_id'];
} else {
    $max_id = 0;
}

$next_id = $max_id + 1;

$created_at = date("Y-m-d H:i:s");

// Encriptar la contraseña 
$hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

// Consulta preparada
$sql_insert = "INSERT INTO users (role, correo, contrasena, cedula_profesional, created_at, active) VALUES (?, ?, ?, NULL, ?, ?)";
$stmt = $conn->prepare($sql_insert);

// Asignar valores a los input
$stmt->bind_param("ssssi", $role, $correo, $hashed_password, $created_at, $active);

// Asignar valor a active
$active = 1;

// Ejecutar consulta
if ($stmt->execute()) {
    
    $user_id = $stmt->insert_id;

    session_start();
    $_SESSION['user_id'] = $user_id;

    header("Location: welcome.php");  
    exit();
} else {
    echo "Error al registrar el paciente: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
