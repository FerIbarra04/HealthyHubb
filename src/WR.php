<?php

// Obtén el ID del usuario de la URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Verificar y validar el ID del usuario
if (!is_numeric($id) || $id <= 0) {
    // error:.
    echo "Invalid user ID.";
    exit;
}

//conectarte a la base de datos 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "healthyhubb";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consultar la información del usuario uniendo ambas tablas SELECT UNIENDO TABLAS
$sql = "SELECT wr_user.id AS wr_id, wr_user.user_id AS wr_user_id, wr_user.height, wr_user.weight, wr_user.bmi, wr_user.WRcomments, wr_user.created_at, user_information.*
        FROM wr_user
        INNER JOIN user_information ON wr_user.user_id = user_information.user_id
        WHERE user_information.id = $id";

$result = $conn->query($sql);

// Verificar si se encontró el usuario
if ($result->num_rows > 0) {
    $userData = $result->fetch_assoc();

    // Mostrar la información del usuario
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Information</title>
        <link rel="stylesheet" href="css\WR.css">
    </head>
    <body>
    <header class="header">  
        <div class="home">
            <a href="homeDr.php">Home</a>
        </div>
        <div class="logo">
            <a href="homeCl.html"><img src="img\logoH.png"></a>
        </div>
    </header>

    <h1 class="title">User Information</h1>
        <div class="linea"></div>
    <section class="wr-history-containerDos">
        <div class="wr-entryDos">
            <div class="Dos">
                <h1 class="topic">Name:</h1>                <span class="informacion"><?php echo $userData['name']; ?></span>
                <h1 class="topic">Last Name:</h1>           <span class="informacion"><?php echo $userData['last_name']; ?></span>
                <h1 class="topic">Date of Birth:</h1>       <span class="informacion"><?php echo $userData['date_of_birth']; ?></span>
                <h1 class="topic">Weight:</h1>              <span class="informacion"><?php echo $userData['weight']; ?></span>
                <h1 class="topic">Height:</h1>              <span class="informacion"><?php echo $userData['height']; ?></span>
                <h1 class="topic">BMI:</h1>                 <span class="informacion"><?php echo $userData['bmi']; ?></span>
            </div>
            <div>
                <h1 class="topic">Gender:</h1>              <span class="informacion"><?php echo $userData['gender']; ?></span>
                <h1 class="topic">Medical Conditions:</h1>  <span class="informacion"><?php echo $userData['medical_conditions']; ?></span>
                <h1 class="topic">Allergy Intolerance:</h1> <span class="informacion"><?php echo $userData['allergy_intolerance']; ?></span>
                <h1 class="topic">Dietary Restrictions:</h1> <span class="informacion"><?php echo $userData['dietary_restrictions']; ?></span>
                <h1 class="topic">Goal:</h1>                <span class="informacion"><?php echo $userData['goal']; ?></span>
                <h1 class="topic">Additional Comments:</h1> <span class="informacion"><?php echo $userData['additional_comments']; ?></span>
            </div>
        </div>
    </section>
        
        
        
        
    <h1 class="title">Historial Weekly Register</h1>
    <div class="linea"></div>


    <?php
    // Consulta para obtener todos los registros de WR asociados a este user
    $wr_sql = "SELECT * FROM wr_user WHERE user_id = " . $userData['user_id'];
    $wr_result = $conn->query($wr_sql);
    
    if ($wr_result->num_rows > 0) {
        echo '<div class="historial-container">'; // Abre el contenedor flex
    
        while ($wr_row = $wr_result->fetch_assoc()) {
            ?>
    <section class="wr-history-container">
        <div class="wr-entry">
            <h1 class="topic">Height:</h1>          <span class="informacion"><?php echo $wr_row['height']; ?></span>
            <h1 class="topic">Weight:</h1>          <span class="informacion"><?php echo $wr_row['weight']; ?></span>
            <h1 class="topic">BMI:</h1>             <span class="informacion"><?php echo $wr_row['bmi']; ?></span>
            <h1 class="topic">WR Comments:</h1>     <span class="informacion"><?php echo $wr_row['WRcomments']; ?></span>
            <h1 class="topic">Register Date:</h1>   <span class="informacion"><?php echo $wr_row['created_at']; ?></span>
        </div>
    </section>
    <?php
    }

    echo '</div>'; // Cierra el contenedor flex
} else {
    echo '<p>No WR data available for this user.</p>';
}
    // Cerrar la conexión
    $conn->close();
} else {
    echo '<p>No data available for this user.</p>';
    // Cerrar la conexión si no se encontro el usuario
    $conn->close();
}
?>
