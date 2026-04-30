<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LogIn</title>
  <link rel="stylesheet" href="css/logIn_style.css" />
</head>

<body>
  <section class="recuadro">
    <div class="form-container">
      <h1 class="title">Login</h1>
      <form action="procesar_login.php" method="post" class="form">
        <input placeholder="Email" class="input" name="email" type="text">
        <input placeholder="Password" class="input" name="password" type="password">
        <div class="buttons">
          <button type="submit">Login</button>
        </div>
      </form>
      <p class="cc">Don't have an Account?<a href="index.html">Create</a></p>
    </div>

    <div class="contenedor">
      <h1>Welcome</h1>
      <p>"It's important to pay attention to portion sizes to avoid overeating and promote weight management."</p>
    </div>
  </section>
</body>

</html>


