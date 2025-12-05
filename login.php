<?php
  include_once("./config/config.php");
  session_start();

  if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === "admin" ) {
      header('Location: admin_dashboard.php');
      exit();
    }else {
      header('Location: operari_dashboard.php');
      exit();
    }
  }

  if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT * FROM Usuaris WHERE email = ?");

    if(!$stmt) {
      die("Error en la preparcion: " .$mysqli->error);
    }

    $stmt->bind_param('s',$email);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows === 1) {
      $usuario = $result->fetch_assoc();
      if(password_verify($password, $usuario['contrasenya_hash'])) {
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nom'] = $usuario['nom'];
        $_SESSION['user_cognoms'] = $usuario['cognoms'];
        $_SESSION['user_email'] = $usuario['email'];
        $_SESSION['user_role'] = $usuario['rol'];
        if ($_SESSION['user_role'] === "admin") {
          header('Location: admin_dashboard.php');
          exit();
        }else {
          header('Location: operari_dashboard.php');
          exit();
        }
      }else {
        die("Error en la contraseña: " .$mysqli->error);
      }
    }else {
      die("Error al encontrar el usuario: ". $mysqli->error);
    }

  }

?>
<!DOCTYPE html>
<html lang="ca">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>StockMaster - Iniciar Sessió</title>
    <link rel="stylesheet" href="style.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body class="login-body">
    <div class="login-container">
      <div class="login-card">
        <h1>StockMaster</h1>
        <h2>Accés al Sistema</h2>
        <form method="post">
          <div class="form-group">
            <label for="email">Correu Electrònic</label>
            <input type="email" id="email" name="email" required />
          </div>
          <div class="form-group">
            <label for="password">Contrasenya</label>
            <input type="password" id="password" name="password" required />
          </div>
          <button type="submit" class="btn btn-primary">Iniciar Sessió</button>
        </form>
        <p class="mt-3">
          No tens compte? <a href="register.php">Ir a registro</a>
        </p>
      </div>
    </div>
  </body>
</html>
