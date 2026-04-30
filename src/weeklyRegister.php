<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\weeklyRegister.css">
    <title>Weekly Register</title>
</head>
<body>
    <header class="header">  
        <div class="home">
            <a href="profile_user.php">Profile</a>
        </div>
        <div class="logo">
            <a href="homeCl.html"><img src="img\logoH.png"></a>
        </div>
    </header>

    <section class="WR">
        <h1>WEEKLY REGISTER</h1>
        <div class="linea"></div>
        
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

            <div class="buttons">
                <button type="submit">Upload</button>
            </div>
        </form>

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
    </section>
    
</body>
</html>
