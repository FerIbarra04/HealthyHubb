<?php
session_start();

$user_id = $_SESSION['user_id']; 

if (!isset($_SESSION['selected_doctor_id'])) {
  $_SESSION['selected_doctor_id'] = ''; // O asigna el valor predeterminado deseado
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Information Form</title>
  <link rel="stylesheet" href="css\Welcome.css">
</head>
<body>
  <section class="container">
    <div class="container_a">
      <h1>Welcome to</h1>
      <a href="">
        <img src="img\logoH.png">
      </a>
    </div>
  </section>
  <div class="container_form">
    <form action="procesar_formulario.php" method="post">
      <h2 class="topic">Personal Information:</h2>
        <div class="formulario">
          <div class="input-group">
            <label class="label" for="name">Name:</label>
            <input class="input" type="text" name="name" required>
          </div>
          <div class="input-group">
            <label class="label" for="last_name">Lastname:</label>
            <input class="input" type="text" name="last_name" required>
          </div>
          <div class="input-group">
            <label class="label" for="birth_date">Date of Birth:</label>
            <input class="input" type="date" name="birth_date" required>
          </div>
          <div class="input-group">
            <label class="label" for="gender">Gender:</label>
            <select class="label" name="gender" required>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>
      </div>

            <!-- Medical History -->
<h2 class="topic">Medical History:</h2>
<div class="formulario">
    <div class="input-group">
        <label class="label" for="medical_conditions">Medical Conditions:</label>
        <input class="input" type="text" name="medical_conditions"
            placeholder="Diabetes, hypertension, high cholesterol, allergies, etc.">
    </div>
    <div class="input-group">
        <label class="label" for="height">Height (cm):</label>
        <input class="input" id="altura" type="text" name="height" required>
    </div>
    <div class="input-group">
        <label class="label" for="weight">Weight (kg):</label>
        <input class="input" id="peso" type="text" name="weight" required>
        <div class="imc" id="resultado"></div>
        <script>
            function calcularIMC() {
    var altura = parseFloat(document.getElementById('altura').value);
    var peso = parseFloat(document.getElementById('peso').value);

    if (!isNaN(altura) && !isNaN(peso) && altura > 0 && peso > 0) {
        var imc = peso / Math.pow(altura, 2); // Eliminar la división por 100
        document.getElementById('resultado').innerHTML = 'Tu IMC es: ' + imc.toFixed(2);
    } else {
        document.getElementById('resultado').innerHTML = 'Example values: 1.70 cm, 70 kg.';
    }
}

document.getElementById('altura').addEventListener('input', calcularIMC);
document.getElementById('peso').addEventListener('input', calcularIMC);


            
        </script>
    </div>
</div>
          
<h2 class="topic">Dietary History</h2>
      <div class="formulario">
        <div class="input-group">
          <label class="label" for="allergies">Intolerance or Allergy:</label>
          <input class="input" type="text" name="allergies">
        </div>
        <div class="input-group">
          <label class="label" for="dietary_restrictions">Dietary Restrictions:</label>
          <input class="input" type="text" name="dietary_restrictions" placeholder="Vegetarianism, veganism, etc">
        </div>
        <div class="objectives"> 
          <label>Lose Weight</label>
          <input type="radio" name="objective" value="lose_weight">
          <label>Gain Weight</label>
          <input type="radio" name="objective" value="gain_weight">
          <label>Maintain Weight</label>
          <input type="radio" name="objective" value="maintain_weight">
          <label>Gain Muscle Mass</label>
          <input type="radio" name="objective" value="gain_muscle_mass">
          <label>Maintain Muscle Mass</label>
          <input type="radio" name="objective" value="maintain_muscle_mass">
      </div>     
        <div class="input-group">
          <label class="label" for="comments">Additional Comments:</label>
          <textarea class="input" name="comments" rows="4"></textarea>
        </div>
      </div>

      
      <h2 class="topic">Select Doctor</h2>
      <div class="formulario">

                <?php
          // Consulta 
          $conn = new mysqli('localhost', 'root', '', 'healthyhubb');

          if ($conn->connect_error) {
              die("Error al conectar con la base de datos: " . $conn->connect_error);
          }

          $sql_select_doctors = "SELECT * FROM doctors";
          $result_doctors = $conn->query($sql_select_doctors);

          if ($result_doctors->num_rows > 0) {
              while ($row = $result_doctors->fetch_assoc()) {
                  // Información de cada doctor
                  $doctor_id = $row['doctor_id']; // Obtener el ID del doctor
          ?>
        <div class="chosse">
            <input type="radio" name="doctor" value="<?php echo $doctor_id; ?>" <?php echo ($doctor_id == $_SESSION['selected_doctor_id']) ? 'checked' : ''; ?>>
            <div class="datos">
                <img class="foto" src="img\nutriologa.png">
                <div class="info">
                    <h1 class="nombre"><?php echo $row['doctor_name']; ?></h1>
                    <h1 class="descripcion"><?php echo $row['additional_info']; ?></h1>
                    <p class="precio">ONLINE CONSULTATION $400</p>
                </div>
            </div>
        </div>
<?php
    }
} else {
    echo "No hay doctores disponibles.";
}

$conn->close();
?>

  <div class="ultimo">
      <p>Let's start this exciting journey toward a healthier life together!</p>
      <div class="buttons">
        <a href="homeCl.html">
          <button type="submit" value="Submit">Start</button>
        </a>
      </div>
      </div>
    </form>
  </div>
  
</body>

                    </html>