<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $conn = new mysqli('localhost', 'root', '', 'healthyhubb');
    
    if ($conn->connect_error) {
        die("Error al conectar con la base de datos: " . $conn->connect_error);
    }

    session_start();

    $user_id = $_SESSION['user_id']; 

    // Verificar si 'name', 'last_name', 'birth_date', 'gender', 'medical_conditions', 'height', 'weight', 'allergies', 'dietary_restrictions', 'objective', 'comments', 'doctor' están definidos en $_POST
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
    $date_of_birth = isset($_POST['birth_date']) ? $_POST['birth_date'] : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $medical_conditions = isset($_POST['medical_conditions']) ? $_POST['medical_conditions'] : '';
    $height = isset($_POST['height']) ? $_POST['height'] : '';
    $weight = isset($_POST['weight']) ? $_POST['weight'] : '';

     // Convertir altura a metros para el cálculo del BMI
$heightInMeters = $height / 100;

// Calcular el BMI
$bmi = ($weight / ($heightInMeters * $heightInMeters));

     // Actualizar campo 'bmi' base de datos
     $update_bmi_sql = "UPDATE WR_user SET bmi = ? WHERE user_id = ? AND id = ?";
     $stmt_update_bmi = $conn->prepare($update_bmi_sql);
     $stmt_update_bmi->bind_param("dii", $bmi, $user_id, $wr_id);

     if ($stmt_update_bmi->execute())

    $allergy_intolerance = isset($_POST['allergies']) ? $_POST['allergies'] : '';
    $dietary_restrictions = isset($_POST['dietary_restrictions']) ? $_POST['dietary_restrictions'] : '';
    $goal = isset($_POST['objective']) ? $_POST['objective'] : '';
    $additional_comments = isset($_POST['comments']) ? $_POST['comments'] : '';
    $chosen_doctor = isset($_POST['doctor']) ? $_POST['doctor'] : '';

    $_SESSION['name'] = $name;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Verificar si 'doctor' está definido en $_POST
        $chosen_doctor = isset($_POST['doctor']) ? $_POST['doctor'] : '';
    
        // Validar que el valor de 'doctor' sea un número entero positivo
        if (!ctype_digit($chosen_doctor) || $chosen_doctor <= 0) {
            // Manejar el caso en que el valor de 'doctor' no sea válido
            echo "Error: Por favor, selecciona un doctor válido.";
            exit();
        }
    
        // Asignar el ID del doctor directamente al valor seleccionado
        $doctor_id = $chosen_doctor;
    
        // Almacenar la información del doctor seleccionado en la sesión del paciente
        $_SESSION['selected_doctor_id'] = $doctor_id;

    }

    $sql = "INSERT INTO user_information (user_id, name, last_name, date_of_birth, gender, medical_conditions, height, weight, bmi, allergy_intolerance, dietary_restrictions, goal, additional_comments, chosen_doctor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("isssssddsssssd", $user_id, $name, $last_name, $date_of_birth, $gender, $medical_conditions, $height, $weight, $bmi, $allergy_intolerance, $dietary_restrictions, $goal, $additional_comments, $doctor_id);

    if ($stmt->execute()){
       
        $last_inserted_id = $conn->insert_id;

        $update_sql = "UPDATE doctors SET assigned_patients = CONCAT(IFNULL(assigned_patients, ''), ',', ?) WHERE doctor_id = ?";
        
        $stmt_update = $conn->prepare($update_sql);
        $stmt_update->bind_param("ii", $last_inserted_id, $doctor_id);
        
        if ($stmt_update->execute()) {
            header("Location: homeCl.php");
            exit();
        } else {
            echo "Error updating the patients assigned to the doctor: " . $stmt_update->error;
        }
    } else {
        echo "Error registering information: " . $stmt->error;
    }
    
    $stmt->close();
    $stmt_update->close();
    $conn->close();
}
?>

