<?php
session_start();

// Establecer la conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

// Verificar la conexión
if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}

// Inicializar $row y $user_row como arrays vacíos
$row = [];
$user_row = [];

// Recuperar la información del usuario si está disponible
if (isset($_SESSION['doctor_id'])) {
    $doctor_id = $_SESSION['doctor_id'];

    $doctor_sql = "SELECT * FROM doctors WHERE doctor_id = ?";
    $doctor_stmt = $conn->prepare($doctor_sql);

    if ($doctor_stmt) {
        $doctor_stmt->bind_param("i", $doctor_id);
        $doctor_stmt->execute();
        $doctor_result = $doctor_stmt->get_result();

        if ($doctor_result->num_rows > 0) {
            $row = $doctor_result->fetch_assoc();
        } else {
            die("Doctor no encontrado en la base de datos.");
        }
    } else {
        die("Error en la preparación de la consulta de doctor: " . $conn->error);
    }

    // Recuperar información de usuario relacionada con el doctor
    $user_sql = "SELECT * FROM users WHERE user_id = ?";
    $user_stmt = $conn->prepare($user_sql);

    if ($user_stmt) {
        $user_stmt->bind_param("i", $doctor_id);
        $user_stmt->execute();
        $user_result = $user_stmt->get_result();

        if ($user_result->num_rows > 0) {
            $user_row = $user_result->fetch_assoc();
        } else {
            die("Usuario no encontrado en la base de datos.");
        }
    } else {
        die("Error en la preparación de la consulta de usuario: " . $conn->error);
    }
}

// Verifica si se ha enviado el formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recupera la información adicional enviada por el formulario
    $new_doctor_name = $_POST['doctor_name'];
    $new_additional_info = $_POST['additional_info'];

    // Actualiza la información en la tabla doctors
    $update_doctor_sql = "UPDATE doctors SET doctor_name = ?, additional info = ? WHERE doctor_id = ?";
    $update_doctor_params = [$new_doctor_name, $new_additional_info, $doctor_id];
    $update_doctor_types = "ssi";  // Ajusta esto según los tipos de tus columnas
    $update_doctor_stmt = $conn->prepare($update_doctor_sql);

    if ($update_doctor_stmt) {
        $update_doctor_stmt->bind_param($update_doctor_types, ...$update_doctor_params);
        $update_doctor_stmt->execute();

        // Redirige al médico a otra página después de la actualización
        header("Location: homeDr.php");
        exit();
    } else {
        die("Error en la preparación de la consulta de actualización de doctor: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Doctor Profile</title>
  <link rel="stylesheet" href="css\CreateProfileDr.css"/>
</head>
<body>
  <h1 class="topic">Create Doctor Profile</h1>
  <section class="hola">
    <div class="chosse">
      <form class="datos formulario" method="post" action="" enctype="multipart/form-data">
        <img class="foto" src="<?php echo isset($user_row['profile_picture']) ? $user_row['profile_picture'] : 'img/default_profile_picture.jpg'; ?>" alt="Profile Picture">
        <div class="info">
          <!-- Nombre del doctor -->
          <div class="input-group">
            <label class="label" for="name">Name:</label>
            <input class="input" type="text" name="doctor_name" value="<?php echo isset($row['doctor_name']) ? $row['doctor_name'] : ''; ?>" required>
          </div>
          <!-- Descripción adicional -->
          <div class="input-group">
            <label class="label" for="name">Description:</label>
            <input class="input" type="text" name="additional_info" value="<?php echo isset($row['additional_info']) ? $row['additional_info'] : ''; ?>" required>
          </div>
          <!-- Cargar foto de perfil -->
          <div class="input-group">
            <label class="label" for="profile_picture">Profile Picture:</label>
            <input type="file" name="profile_picture">
          </div>
          <p class="precio">ONLINE CONSULTATION $400</p>

          <!-- Botón de actualización -->
          <button type="submit">Update Profile</button>
        </div>
      </form>
    </div>
  </section>
</body>
</html>

