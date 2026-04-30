<?php
session_start();

// Verificar si el ID del doctor está almacenado en la sesión
if (isset($_SESSION['doctor_id'])) {
    // ID del doctor
    $doctor_id = $_SESSION['doctor_id'];

    // Conectar a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'healthyhubb');

    // solicitud de eliminación
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_patient'])) {
        $patient_id_to_delete = $_POST['patient_id'];
        $sql_delete_patient = "UPDATE doctors SET assigned_patients = REPLACE(assigned_patients, ?, '') WHERE doctor_id = ?";
        $stmt_delete_patient = $conn->prepare($sql_delete_patient);
        $stmt_delete_patient->bind_param("si", $patient_id_to_delete, $doctor_id);
        $stmt_delete_patient->execute();
        $stmt_delete_patient->close();
    }

    // Consultar la lista de IDs de pacientes 
    $sql = "SELECT assigned_patients FROM doctors WHERE doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row !== null) {
        // Obtener la lista de IDs de pacientes asignados
        $assigned_patients = $row['assigned_patients'];

        // Verificar si hay pacientes asignados
        if ($assigned_patients) {
            // Crear un array de marcadores de posición según la cantidad de IDs de pacientes
            $placeholders = implode(',', array_fill(0, count(explode(',', $assigned_patients)), '?'));

            // Consultar la información de los pacientes asignados
            $sql_patients = "SELECT id, name, last_name FROM user_information WHERE id IN ($placeholders)";
            $stmt_patients = $conn->prepare($sql_patients);

            // Vincular los IDs de pacientes como parámetros
            $stmt_patients->bind_param(str_repeat('i', count(explode(',', $assigned_patients))), ...explode(',', $assigned_patients));

            // Ejecutar la consulta
            $stmt_patients->execute();

            // Obtener los resultados
            $result_patients = $stmt_patients->get_result();
            
            if ($result_patients === false) {
                // Manejar errores de consulta
                $error_message = "Error en la consulta de pacientes: " . $conn->error;
            } else {
                $patients = $result_patients->fetch_all(MYSQLI_ASSOC);
            }

            $stmt_patients->close();
        } else {
            $patients = array(); // No hay pacientes asignados
        }
    } 
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr Home</title>
    <link rel="stylesheet" href="css\homeDr.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="img\logoH.png">
        </div>
        <div class="perfil">
            <a href="logout.php" class="cerrar-sesion">
                <img class="cerrarSesion" src="img\cerrarSesion.png">    
            </a>
            <a href="profile_dr.php">
                <img src="img\user.png">
            </a>
        </div>
    </header>

    <!-- BIENVENIDA -->
    <h2 class="bienvenida">Welcome <?php echo isset($doctor_name) ? $doctor_name : "Doctor"; ?> to Healthy Hubb!</h2>

    <!-- Segunda Parte -->
    <div class="contenedor">
        <img class="imagen-fondo" src="img\fondoDr.jpeg">
        <div class="texto">
            <h1>Your expertise and dedication are changing lives every day!</h1>
            <h1>Keep making a difference in your patients' health</h1>
        </div>
    </div>
    <section class="dos">
        <h1>Send your recommendations for diets and products</h1>
        <div class="buttons">
            <a href="logIn.html">
                <button>Click here</button>
            </a>
        </div>
    </section>

    
    </section>
    
   <!-- Lista de pacientes asignados -->
<section class="pacients">
    <div class="pacients_a">
        <h1>Your patients</h1>
    </div>
    <h2>Don't forget to check their progress and communicate with your patients</h2>
    <div class="lista">
        <?php if (isset($error_message)): ?>
            <div>Error: <?php echo $error_message; ?></div>
        <?php elseif (empty($patients)): ?>
            <div class="no">No patients assigned yet.</div>
        <?php else: ?>
            <?php foreach ($patients as $patient): ?>
                <div class="patient-box">
                    <form action="" method="post">
                        <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                        <a href="WR.php?id=<?php echo $patient['id']; ?>">
                            <div class="patient-info">
                                <p>Name: <?php echo $patient['name'] . ' ' . $patient['last_name']; ?></p>
                            </div>
                        </a>
                        <button class="button" type="submit" name="delete_patient">
                            <span class="button-content">Delete </span>
                        </button>
                        <style>
                            .button {
                                position: relative;
                                overflow: hidden;
                                height: 3rem;
                                padding: 0 2rem;
                                border-radius: 1.5rem;
                                background: #3d3a4e;
                                background-size: 400%;
                                color: #fff;
                                border: none;
                                }

                                .button:hover::before {
                                transform: scaleX(1);
                                }

                                .button-content {
                                position: relative;
                                z-index: 1;
                                }

                                .button::before {
                                content: '';
                                position: absolute;
                                top: 0;
                                left: 0;
                                transform: scaleX(0);
                                transform-origin: 0 50%;
                                width: 100%;
                                height: inherit;
                                border-radius: inherit;
                                background: linear-gradient(
                                    82.3deg,
                                    rgba(150, 93, 233, 1) 10.8%,
                                    rgba(99, 88, 238, 1) 94.3%
                                );
                                transition: all 0.475s;
                                }
                        </style>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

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