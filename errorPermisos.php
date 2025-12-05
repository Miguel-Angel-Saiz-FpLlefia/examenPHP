<?php
    session_start();
    if(!$_SESSION['user_role']) {
        header('Location: ./login.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>No tines permisos para poder entrar en esta sección!</p>
    <?php
        if($_SESSION['user_role'] === "admin") {
            echo "<a href='./admin_dashboard.php'>Ir hacia el dashboard del admin</a>";
        }else {
            echo "<a href='./operari_dashboard.php'>Ir hacia el dashboard del operario</a>";
        }
    ?>
</body>
</html>