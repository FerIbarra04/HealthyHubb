<?php
session_start();

// Establecer la conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

// Verificar la conexión
if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}

// Inicializar $row como un array vacío
$row = [];

// Recuperar la información del usuario si está disponible
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM user_information WHERE user_id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        } else {
            die("Usuario no encontrado en la base de datos.");
        }
    } else {
        die("Error en la preparación de la consulta: " . $conn->error);
    }
}

// Verificar si se ha enviado el formulario de edición
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener datos del formulario y realizar la actualización en la base de datos
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
    $date_of_birth = isset($_POST['date_of_birth']) ? $_POST['date_of_birth'] : '';

    // Actualizar la información en la base de datos
    $update_sql = "UPDATE user_information SET ";
    $update_params = [];
    $update_types = "";

    // Verificar y agregar cada campo al SQL y parámetros
    if (!empty($name)) {
        $update_sql .= "name = ?, ";
        $update_params[] = $name;
        $update_types .= "s";
    }

    if (!empty($last_name)) {
        $update_sql .= "last_name = ?, ";
        $update_params[] = $last_name;
        $update_types .= "s";
    }

    // Elimina la coma extra al final de la consulta
    $update_sql = rtrim($update_sql, ", ");

    // Agrega la condición WHERE
    $update_sql .= " WHERE user_id = ?";
    $update_params[] = $user_id;
    $update_types .= "i";

    $update_stmt = $conn->prepare($update_sql);

    if ($update_stmt) {
        $update_stmt->bind_param($update_types, ...$update_params);

        if ($update_stmt->execute()) {
            // Redirigir a la página del perfil después de la actualización
            header("Location: profile_user.php");
            exit();
        } else {
            echo "Error updating profile: " . $update_stmt->error;
        }
    } else {
        echo "Error preparing update statement: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="css\editProfile.css">
</head>
<body>
    <header class="header">  
        <div class="home">
            <a href="profile_user.php">Home</a>
        </div>
        <div class="logo">
            <a href="homeCl.html"><img src="img\logoH.png"></a>
        </div>
    </header>
    <section class="WR">
        <h1>Editar Perfil</h1>
        <div class="linea"></div>
        
        <form method="post" action="">
            <input class="input" placeholder="Name" type="text" name="name" value="<?php echo $row['name']; ?>" required>

            <input class="input" placeholder="Last Name" type="text" name="last_name" value="<?php echo $row['last_name']; ?>" required> 
        <div class="buttons">
                <button type="submit" value="Guardar Cambios">Save Changes</button>
            </div>
        </form>    

    </section>
</body>
</html>