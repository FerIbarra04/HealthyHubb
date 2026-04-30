<?php
session_start();

// Establecer la conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

// Verificar la conexión
if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}

// Recuperar la info del usuario
$user_id = $_SESSION['user_id'];

// Consulta SQL para obtener Weekly Register 
$sql_wr_history = "SELECT * FROM WR_user WHERE user_id = ?";
$stmt_wr_history = $conn->prepare($sql_wr_history);
$stmt_wr_history->bind_param("i", $user_id);
$stmt_wr_history->execute();
$result_wr_history = $stmt_wr_history->get_result();

// Almacenar  Weekly Register en un array
$weekly_registers_history = $result_wr_history->fetch_all(MYSQLI_ASSOC);

// Cerrar la conexión
$stmt_wr_history->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\weeklyRegisterHistory.css">
    <title>Historial Weekly Register</title>
</head>
<body>
    <header class="header">  
        <div class="home">
            <a href="homeCl.php">
            <img src="img\casa.png">
            </a>
        </div>
        <div class="logo">
            <a href="homeCl.html">
                <img src="img\logoH.png" alt="HealthyHub Logo">
            </a>
        </div>
    </header>

        <h1 class="title">Historial Weekly Register</h1>
        <div class="linea"></div>


    <section class="wr-history-container">
        <?php if (empty($weekly_registers_history)): ?>
            <p>No hay registros disponibles.</p>
        <?php else: ?>
            <?php foreach ($weekly_registers_history as $wr): ?>
                <div class="wr-entry">
                    <h1 class="topic">Height:</h1>          <span class="informacion"><?php echo $wr['height']; ?> cm</span>
                    <h1 class="topic">Weight:</h1>         <span class="informacion"><?php echo $wr['weight']; ?> kg</span>
                    <h1 class="topic">BMI:</h1>            <span class="informacion"><?php echo $wr['bmi']; ?></span>
                    <h1 class="topic">Commments:</h1>      <span class="informacion"><?php echo $wr['WRcomments']; ?></span>
                    <h1 class="topic">Register Date:</h1>  <span class="informacion"><?php echo $wr['created_at']; ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</body>
</html>

