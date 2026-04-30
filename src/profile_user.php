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
    <!--<div class="perfil">
        <img src="user.png" id="fotoPerfil">
        <div class="botones" id="botones">
            <img src="eliminar.png" alt="Bote de basura" class="boton" id="botonBasura">
            <img src="lapiz.png" alt="Lapiz" class="boton" id="botonLapiz">
        </div>
    </div>-->
    <section class="cuerpo">
        <section class="firstInf">
            <div class="a">
                <h1 class="titleFI">First Information</h1>
                <img class="imgPerfil" src="img/user.png">
            </div>
            <div class="datesUsr">
                <p class="topic">Name:          <span class="informacion"><?php echo $row_user_info['name']; ?></span></p>        
                <p class="topic">Last name:     <span class="informacion"><?php echo $row_user_info['last_name']; ?></span></p>   
                <p class="topic">Birthdate:     <span class="informacion"><?php echo $row_user_info['date_of_birth']; ?></span></p>   
                <p class="topic">Gender:        <span class="informacion"><?php echo $row_user_info['gender']; ?></span></p>
                <p class="topic">Weight:        <span class="informacion"><?php echo $row_user_info['weight']; ?></span></p>
                <p class="topic">Height:        <span class="informacion"><?php echo $row_user_info['height']; ?></span></p> 
                <p class="topic">BMI:           <span class="informacion"><?php echo $row_user_info['bmi']; ?></span></p>
                <div class="c">
                    <p class="topic">Comments:</p> <span class="informacion"><?php echo $row_user_info['additional_comments']; ?></span>
                </div>
            </div>
        </section>
        <section class="contentWR">
                
            <h1 class="titleWR"><img src="img\smile.png" class="smile">Don't forget to upload your progress</h1>
            
            <!--Formulario Desplegable-->
                <div class="buttons">
                    <!--<a href="weeklyRegister.php">-->
                        <button id="botonDesplegar" class="button boton">WEEKLY REGISTER</button>
                    <!--</a>-->
                </div>
                <div id="formularioDesplegable" class="formulario">
                    <form action="procesar_actualizacion.php" method="post" onsubmit="return calcularIMCyEnviar();">
                        <input name="height" class="input" type="text" placeholder="Height" required>
                        <input name="weight" class="input" type="text" placeholder="Weight" required>
                    
                        <!-- Agregar la sección para mostrar el IMC -->
                        <div class="imc" id="resultado"></div>
                        <div id="imcSection" style="display:none;">
                            <p>Tu IMC es: <span id="imcValue"></span></p>
                        </div>
                        <div class="input-group">
                            <textarea class="input" name="WRcomments" rows="4" placeholder="Additional Comments:"></textarea>
                        </div>

                        <input name="created_at" class="input" type="date" placeholder="Register Date" required>

                        <div class="btn">
                            <button type="submit">Upload</button>
                        </div>
                    </form>
                    <!--Calcular IMC-->
                    <script>
                        function calcularIMC() {
                            var altura = parseFloat(document.getElementsByName('height')[0].value.replace(',', '.'));
                            var peso = parseFloat(document.getElementsByName('weight')[0].value.replace(',', '.'));
                            
                            if (!isNaN(altura) && !isNaN(peso) && altura > 0 && peso > 0) {
                                var imc = peso / Math.pow(altura, 2);
                                document.getElementById('resultado').innerHTML = 'Tu IMC es: ' + imc.toFixed(2);

                                
                                // Asignar el valor del IMC al campo oculto "bmi" para ser enviado al formulario
                                document.getElementsByName('bmi')[0].value = imc.toFixed(2);

                                // Mostrar la sección de IMC
                                document.getElementById('imcSection').style.display = 'block';
                                document.getElementById('imcValue').innerHTML = imc.toFixed(2);
                            } else {
                                document.getElementById('resultado').innerHTML = 'Por favor, ingresa valores numéricos válidos.';
                            }
                        }

                        function calcularIMCyEnviar() {
                            calcularIMC();
                            return true;
                        }

                        // Agregar listeners para calcular el IMC en tiempo real
                        document.getElementsByName('height')[0].addEventListener('input', calcularIMC);
                        document.getElementsByName('weight')[0].addEventListener('input', calcularIMC);
                    </script>
                </div>
                <!--SCRIPT para hacerlo desplegable-->
                <script>
                    document.getElementById("botonDesplegar").addEventListener("click", function() {
                    var formulario = document.getElementById("formularioDesplegable");
                    if (formulario.classList.contains("mostrando")) {
                        formulario.classList.remove("mostrando"); // Ocultar el formulario
                    } else {
                        formulario.classList.add("mostrando"); // Mostrar el formulario
                    }
                    });

                    document.getElementById("botonEnviar").addEventListener("click", function() {
                    var formulario = document.getElementById("formularioDesplegable");
                    formulario.classList.remove("mostrando"); // Ocultar el formulario al enviar
                    });
                </script>

            <!------------------------------------------------------------------------------>
            <div class="buttons">
                <a href="weeklyRegisterHistory.php">
                    <button class="button"> Weekly Registration History</button>
                </a>
            </div>
        </section>
        
        <section>
            <div class="c">
                <img src="img/user.png"> 
                <h1 class="name">Hi! I'm your doctor:</h1>
                <h1 class="myName"><?php echo $doctor_name; ?></h1>
            </div>
        </section>
    </section>
            
        
</body>
</html>
