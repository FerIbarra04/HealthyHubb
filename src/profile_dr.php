<?php
session_start();

// Inicializar las variables
$doctor_id = $doctor_name = $doctor_info = array();

if (isset($_SESSION['doctor_id'])) {
    $doctor_id = $_SESSION['doctor_id'];

    // Conectar a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'healthyhubb');

    if ($conn->connect_error) {
        die("Error al conectar con la base de datos: " . $conn->connect_error);
    }

    // Leer (Read)
    $sql = "SELECT * FROM doctors WHERE doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $doctor_info = $result->fetch_assoc();
        $doctor_name = $doctor_info['doctor_name'];
    }

    $stmt->close();

    // Actualizar 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['update_name']) || isset($_POST['update_description']))) { 

        $new_name = $_POST['new_name'];
        $new_description = $_POST['new_description'];

        // Actualizar la información en la base de datos
        $sql_update = "UPDATE doctors SET doctor_name=?, additional_info=? WHERE doctor_id=?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssi", $new_name, $new_description, $doctor_id);
        $stmt_update->execute();
        $stmt_update->close();

        // Recargar la información después de la actualización
        $sql_refresh = "SELECT * FROM doctors WHERE doctor_id = ?";
        $stmt_refresh = $conn->prepare($sql_refresh);
        $stmt_refresh->bind_param("i", $doctor_id);
        $stmt_refresh->execute();
        $result_refresh = $stmt_refresh->get_result();

        if ($result_refresh->num_rows > 0) {
            $doctor_info = $result_refresh->fetch_assoc();
            $doctor_name = $doctor_info['doctor_name'];
        }

        $stmt_refresh->close();
    }

    // Eliminar cuenta 
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_account'])) {
        // Eliminar la cuenta de la tabla "doctors"
        $sql_delete_doctor = "DELETE FROM doctors WHERE doctor_id=?";
        $stmt_delete_doctor = $conn->prepare($sql_delete_doctor);
        $stmt_delete_doctor->bind_param("i", $doctor_id);
        $stmt_delete_doctor->execute();
        $stmt_delete_doctor->close();

        // Eliminar la cuenta de la tabla "users"
        $sql_delete_user = "DELETE FROM users WHERE id=?";
        $stmt_delete_user = $conn->prepare($sql_delete_user);
        $stmt_delete_user->bind_param("i", $doctor_id);
        $stmt_delete_user->execute();
        $stmt_delete_user->close();

        // Redirigir a la página de inicio de sesión después de eliminar la cuenta
        header("Location: login.php");
        exit();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/profile_dr.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Profile Dr.</title>
</head>
<body>
    <header class="header">  
        <div class="home">
        <a href="homeDr.php">Home</a>
        </div>
        <div class="logo">
            <img src="img\logoH.png">  
        </div>
    </header>
            <section class="container">
                <div class="datos">
                    <form action="profile_dr.php" method="POST">
                            <img class="foto" src="img\nutriologa.png">
                            <h1 class="topic">Name:</h1> 
                            <span class="informacion">
                                <?php echo isset($doctor_info['doctor_name']) ? $doctor_info['doctor_name'] : ''; ?>
                            </span>
                                    <!-- Campo de edición para el nombre -->
                                <input class="input" type="text" name="new_name" id="new_name" value="<?php echo isset($doctor_info['doctor_name']) ? $doctor_info['doctor_name'] : ''; ?>" required>
                                
                                <button type="submit" name="update_name" value="Update">
                                    <span class="circle1"></span>
                                    <span class="circle2"></span>
                                    <span class="circle3"></span>
                                    <span class="circle4"></span>
                                    <span class="circle5"></span>
                                    <span class="text">Update</span>
                                </button>
                                
                            <h1 class="topic">  Description:</h1> 
                            <span class="informacion">
                            <span>
                                <?php echo isset($doctor_info['additional_info']) ? $doctor_info['additional_info'] : ''; ?>
                            </span>
                                    <!-- Campo de edición para la descripción -->
                                <input class="input" type="text" name="new_description" id="new_description" value="<?php echo isset($doctor_info['additional_info']) ? $doctor_info['additional_info'] : ''; ?>" required>
                                <button type="submit" name="update_name" value="Update">
                                    <span class="circle1"></span>
                                    <span class="circle2"></span>
                                    <span class="circle3"></span>
                                    <span class="circle4"></span>
                                    <span class="circle5"></span>
                                    <span class="text">Update</span>
                                </button>
                                
                                <style>
                                    button {
  font-family: Arial, Helvetica, sans-serif;
  font-weight: bold;
  color: white;
  background-color: #8ED1F7;
  padding: 1em 2em;
  border: none;
  border-radius: .6rem;
  position: relative;
  cursor: pointer;
  overflow: hidden;
  margin: 10px;
}

button span:not(:nth-child(6)) {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  height: 30px;
  width: 30px;
  background-color: #0c66ed;
  border-radius: 50%;
  transition: .6s ease;
}

button span:nth-child(6) {
  position: relative;
}

button span:nth-child(1) {
  transform: translate(-3.3em, -4em);
}

button span:nth-child(2) {
  transform: translate(-6em, 1.3em);
}

button span:nth-child(3) {
  transform: translate(-.2em, 1.8em);
}

button span:nth-child(4) {
  transform: translate(3.5em, 1.4em);
}

button span:nth-child(5) {
  transform: translate(3.5em, -3.8em);
}

button:hover span:not(:nth-child(6)) {
  transform: translate(-50%, -50%) scale(4);
  transition: 1.5s ease;
}
  
                                </style>
                            <!--formulario para eliminar la cuenta -->
                        <form action="profile_dr.php" method="POST">
                            <div class="buttons">
                                <button type="submit" name="delete_account" value="Delete Account">Delete Account </button>
                            </div>
                        </form>
                    </form>
                </div>
            </section>

    <section class="contenedor">
        <div class="a">
            <h1>Your Membership</h1>
            <p>When I start within Healthy Hubb</p>
            <?php if (!empty($doctor_info['created_at'])): ?>
                <p>Membership Since: <?php echo $doctor_info['created_at']; ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="contenedor_u">
        <div class="tema">
            <h2>CONTACT US</h2>
            <p>Have questions or need assistance? Feel free to reach out to us at</p>
        </div>
        <ul>
            <a href="https://www.facebook.com/" target="_blank">
                <li style="--1:#ff0000;--j:rgb(246, 202, 202);">
                    <span class="icon"><i class="fa fa-envelope-o"></i></span>
                    <span class="titulo">Email</span>
                    <link href="www.facebook.com">
                </li>
            </a>
        </ul>
    </section>
</body>
</html>