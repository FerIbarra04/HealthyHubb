<?php
session_start();

// Establecer la conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'healthyhubb');

// Verificar la conexión
if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}

// Recuperar la información del usuario
$user_id = $_SESSION['user_id'];

// Obtener información del usuario
$sql_user_info = "SELECT * FROM user_information WHERE user_id = ?";
$stmt_user_info = $conn->prepare($sql_user_info);
$stmt_user_info->bind_param("i", $user_id);
$stmt_user_info->execute();
$result_user_info = $stmt_user_info->get_result();

if ($result_user_info->num_rows > 0) {
    $row_user_info = $result_user_info->fetch_assoc();

    // Obtener el nombre del doctor seleccionado
    $chosen_doctor = $row_user_info['chosen_doctor']; 

    // Obtener información del doctor seleccionado
    $sql_doctor_info = "SELECT doctor_name FROM doctors WHERE doctor_id = ?";
    $stmt_doctor_info = $conn->prepare($sql_doctor_info);
    $stmt_doctor_info->bind_param("i", $chosen_doctor);
    $stmt_doctor_info->execute();
    $result_doctor_info = $stmt_doctor_info->get_result();

    if ($result_doctor_info->num_rows > 0) {
        $row_doctor_info = $result_doctor_info->fetch_assoc();
        $doctor_name = $row_doctor_info['doctor_name'];
    } else {
        $doctor_name = "Doctor no encontrado";
    }
} else {
    // Manejar el caso en que no se encuentre la información del usuario
    die("Error: Información del usuario no encontrada.");
}
// Obtener todos los registros de Weekly Register del usuario
$sql_wr_history = "SELECT * FROM WR_user WHERE user_id = ?";
$stmt_wr_history = $conn->prepare($sql_wr_history);
$stmt_wr_history->bind_param("i", $user_id);
$stmt_wr_history->execute();
$result_wr_history = $stmt_wr_history->get_result();

// Almacenar todos los registros de Weekly Register en un array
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
    <link rel="stylesheet" href="css\profile_user.css">
    <title>Perfil del Usuario</title>
    <script>
        function confirmarEliminacion() {
            var respuesta = confirm("¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.");

            if (respuesta) {
                // Si el usuario confirma la eliminación, activar el botón de submit y enviar el formulario
                document.getElementById("confirmDeleteButton").click();
            } else {
                // Si el usuario cancela, no hacer nada
            }
        }
    </script>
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
    <h1 class="first">First Information</h1>

    <section class="dates">
        <img src="img/user.png">
        <div class="a">
            <h1 class="topic">Name:</h1>        <span class="informacion"><?php echo $row_user_info['name']; ?></span>
            <h1 class="topic">Last name:</h1>   <span class="informacion"><?php echo $row_user_info['last_name']; ?></span>
            <h1 class="topic">Birthdate:</h1>   <span class="informacion"><?php echo $row_user_info['date_of_birth']; ?></span>
            <h1 class="topic">Gender:</h1>      <span class="informacion"><?php echo $row_user_info['gender']; ?></span>
        </div>
        <div class="b">
            <h1 class="topic">Weight:</h1>      <span class="informacion"><?php echo $row_user_info['weight']; ?></span>
            <h1 class="topic">Height:</h1>       <span class="informacion"><?php echo $row_user_info['height']; ?></span>
            <h1 class="topic">BMI:</h1>         <span class="informacion"><?php echo $row_user_info['bmi']; ?></span>
            <!-- Agrega más campos según sea necesario -->
        </div>
        <div class="c">
            <h1 class="topic"> Comments:</h1> <span class="informacion"><?php echo $row_user_info['additional_comments']; ?></span>
        </div>
    </section>
    <section class="misBotones">
        <a href="editProfile.php">
            <button class="cta">
                <span>Edit Profile</span>
                <svg viewBox="0 0 13 10" height="10px" width="15px">
                    <path d="M1,5 L11,5"></path>
                    <polyline points="8 1 12 5 8 9"></polyline>
                </svg>
            </button>
        </a>
        <form id="deleteForm" method="post" action="deleteAccount.php">
        <button id="confirmDeleteButton" type="submit" name="confirm_delete" style="display: none;"></button>
        <button class="cta" type="button" onclick="confirmarEliminacion()">
            <span>Delete account</span>
            <svg viewBox="0 0 13 10" height="10px" width="15px">
                <path d="M1,5 L11,5"></path>
                <polyline points="8 1 12 5 8 9"></polyline>
            </svg>
        </button>
    </form>
        <style>
            .cta {
                position: relative;
                margin: auto;
                padding: 12px 18px;
                transition: all 0.2s ease;
                border: none;
                background: none;
                margin-right: 10px;
                }

                .cta:before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                display: block;
                border-radius: 50px;
                background: #b1dae7;
                width: 45px;
                height: 45px;
                transition: all 0.3s ease;
                }

                .cta span {
                position: relative;
                font-family: "Ubuntu", sans-serif;
                font-size: 18px;
                font-weight: 700;
                letter-spacing: 0.05em;
                color: #234567;
                }

                .cta svg {
                position: relative;
                top: 0;
                margin-left: 10px;
                fill: none;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke: #234567;
                stroke-width: 2;
                transform: translateX(-5px);
                transition: all 0.3s ease;
                }

                .cta:hover:before {
                width: 100%;
                background: #b1dae7;
                }

                .cta:hover svg {
                transform: translateX(0);
                }

                .cta:active {
                transform: scale(0.95);
                }
        </style>
    </section>
    <section class="contenedor">
            <div class="b">
                <h1>DON’T FORGET UPLOAD YOUR PROGRES</h1>
                <div class="buttons">
                    <a href="weeklyRegister.php">
                        <button class="button">WEEKLY REGISTER</button>
                    </a>
                </div>
                <style>
                    .buttons {
                        /* Convierte el contenedor de botones en un contenedor flexible */
                        display: flex;
                        margin-top: 20px;
                        }

                        .buttons .button {
                        padding: 15px;
                        width: auto;
                        font-size: 16px;
                        font-weight: bold;
                        text-align: center;
                        border-radius: 15px;
                        color: #ffffff;
                        background-color: #096B30;
                        font-family: 'DM Sans', sans-serif;
                        border: none;

                        }

                        .button:hover {
                        background-color: hsl(211, 68%, 74%);
                        cursor: progress;
                        transition: background-color 0.5s;
                        }
                </style>
            </div>
            <!-- Agrega el botón para ver el historial de registros semanales -->
        <a href="weeklyRegisterHistory.php">
        <button class="shadow__btn">
            Weekly Registration History
        </button>
        <style>
            .shadow__btn {
                padding: 10px 20px;
                border: none;
                font-size: 17px;
                color: #fff;
                border-radius: 7px;
                letter-spacing: 4px;
                font-weight: 700;
                text-transform: uppercase;
                transition: 0.5s;
                transition-property: box-shadow;
                }

                .shadow__btn {
                background: rgb(0,140,255);
                box-shadow: 0 0 25px rgb(0,140,255);
                }

                .shadow__btn:hover {
                box-shadow: 0 0 5px rgb(0,140,255),
                            0 0 25px rgb(0,140,255),
                            0 0 50px rgb(0,140,255),
                            0 0 100px rgb(0,140,255);
                }
        </style>
        </a>

            <div class="c">
                <img src="img/user.png"> 
                <h1 class="name">Hi! I'm your doctor:</h1>
                <h1 class="myName"><?php echo $doctor_name; ?></h1>
            </div>
    </section>
</body>
</html>
