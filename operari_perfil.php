<?php
    require_once("./config/config.php");
    session_start();
    if(!isset($_SESSION['user_role'])) {
        header('Location: ./login.php');
        exit();
    }

    if($_SESSION['user_role'] === "admin") {
        header('Location: ./errorPermisos.php');
    }

    if($_SERVER['REQUEST_METHOD'] === "POST") {
        if ($_POST['new_password'] && $_POST['confirm_password']) {
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];
        }
        $nom = $_POST['nom'];
        $apellido = $_POST['cognoms'];
        $email = $_POST['email'];

        if($newPassword !== "" && $confirmPassword != "" && $newPassword === $confirmPassword) {
            $passwordHasheada = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("UPDATE Usuaris set nom = ?, cognoms = ?, email = ?, contrasenya_hash = ? WHERE id = ?");

            if (!$stmt) {
                die("Error en la preparacion: " .$mysqli->error);
            }

            $stmt->bind_param('ssssi', $nom, $apellido, $email, $passwordHasheada, $_SESSION['user_id']);
            if($stmt->execute()) {
                header('Location: operari_perfil.php');
            }else {
                die("Error al actualizar el usuario: " .$mysqli->error);
            }
        }else {
            $stmt = $mysqli->prepare("UPDATE Usuaris set nom = ?, cognoms = ?, email = ? WHERE id = ?");

            if (!$stmt) {
                die("Error en la preparacion: " .$mysqli->error);
            }

            $stmt->bind_param('sssi', $nom, $apellido, $email, $_SESSION['user_id']);
            if($stmt->execute()) {
                header('Location: operari_perfil.php');
            }else {
                die("Error al actualizar el usuario: " .$mysqli->error);
            }
        }

        $_SESSION['user_nom'] = $nom;
        $_SESSION['user_cognoms'] = $apellido;
        $_SESSION['user_email'] = $email;
    }
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockMaster - Editar Perfil</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    
    <aside class="sidebar operari-sidebar">
        <div class="logo">Operari StockMaster</div>
        <nav class="main-nav">
            <a href="operari_dashboard.php" class="nav-item">📝 Registrar Entrada</a>
            <a href="operari_moviments.php" class="nav-item">🔍 Les Meves Entrades</a>
            <a href="operari_perfil.php" class="nav-item active">👤 Editar Perfil</a>
        </nav>
        <div class="user-info">
            <span>👋 Operari: <?php echo $_SESSION['user_nom']." ".$_SESSION['user_cognoms'] ?></span>
            <a href="logout.php" class="logout">Tancar Sessió</a>
        </div>
    </aside>

    <main class="content">
        <header class="header">
            <h2>Editar Perfil d'Usuari</h2>
        </header>

        <div class="card form-card">
            <h3>Dades Personals</h3>
            <form method="post">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?php echo $_SESSION['user_nom'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="cognoms">Cognoms</label>
                    <input type="text" id="cognoms" name="cognoms" value="<?php echo $_SESSION['user_cognoms'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Correu Electrònic (Email)</label>
                    <input type="email" id="email" name="email" value="<?php echo $_SESSION['user_email'] ?>" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full-width">Actualitzar Dades</button>
                <h3 class="mt-4">Canviar Contrasenya</h3>
                    <div class="form-group">
                        <label for="new-password">Nova Contrasenya</label>
                        <input type="password" id="new-password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Confirmar Nova Contrasenya</label>
                        <input type="password" id="confirm-password" name="confirm_password" required>
                    </div>
            </form>

        </div>

    </main>
</body>
</html>