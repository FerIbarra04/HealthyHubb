<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recetas Saludables</title>
    <link rel="stylesheet" href="css/perfilEx.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
        }
        .receta {
            background-color: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        h2 {
            color: #333;
        }
        p {
            color: #666;
        }
        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<header class="header">  
    <div class="home">
        <a href="homeCl.php">
        <img src="img/casa.png">
        </a>
    </div>
    <div class="logo">
        <a href="homeCl.html">
            <img src="img/logoH.png" alt="HealthyHub Logo"> 
        </a>
    </div>
</header>

<body>

<div class="container">
    <center><h1 class="RS">Recetas Saludables</h1></center>
    <style>
        .RS{
            color: #096B30;
            margin: 10PX;
        }
    </style>


    <?php
    // Conexión a la base de datos
    $conexion = new mysqli("localhost", "root", "", "api_hh");

    // Verificar conexión
    if ($conexion->connect_error) {
        die("La conexión falló: " . $conexion->connect_error);
    }

    // Consulta para obtener las primeras 10 recetas
    $consulta = "SELECT * FROM recetas LIMIT 10";
    $resultado = $conexion->query($consulta);

    // Verificar si hay resultados
    if ($resultado->num_rows > 0) {
        // Mostrar cada receta
        while ($fila = $resultado->fetch_assoc()) {
            echo "<div class='receta'>";
            echo "<h2>" . $fila['Nombre'] . "</h2>";
            echo "<p><strong>Ingredientes:</strong> " . $fila['Ingredientes'] . "</p>";
            echo "<p><strong>Procedimiento:</strong> " . $fila['procedimiento'] . "</p>";
            echo "<p><strong>Calorías:</strong> " . $fila['Calorias'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "No se encontraron recetas.";
    }

    // Cerrar conexión
    $conexion->close();
    ?>

</div>

</body>
</html>