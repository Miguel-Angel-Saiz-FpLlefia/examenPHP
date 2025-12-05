<?php
    include_once("./config/config.php");
    session_start();
    if(!isset($_SESSION['user_role'])) {
        header('Location: ./login.php');
        exit();
    }

    if($_SESSION['user_role'] === "admin") {
        header('Location: ./errorPermisos.php');
    }

    if($_SERVER['REQUEST_METHOD'] === "POST") {
        $quantitat = $_POST['quantitat'];
        $notes = $_POST['notes'];
        $id_producte = $_POST['producte'];

        $stmt = $mysqli->prepare("INSERT INTO Moviments (quantitat, notes, producte_id, operari_id) VALUES (?,?,".$id_producte.",".$_SESSION['user_id'].")");

        if(!$stmt) {
            die("Error en la preparacion: ". $mysqli->error);
        }

        $stmt->bind_param('ss', $quantitat, $notes);

        if($stmt->execute()) {
            header('Location: operari_dashboard.php');
            exit();
        }else {
            die("Error en la ejecucion: ". $mysqli->error);
        }

    }

    function mostrarProductes($mysqli) {
        $stmt = $mysqli->query("SELECT * FROM Productes");
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <aside class="sidebar operari-sidebar">
        <div class="logo">Operari StockMaster</div>
        <nav class="main-nav">
            <a href="#" class="nav-item active">📝 Registrar Entrada</a>
            <a href="operari_moviments.php" class="nav-item">🔍 Les Meves Entrades</a>
            <a href="operari_perfil.php" class="nav-item">👤 Editar Perfil</a>
        </nav>
        <div class="user-info">
            <span>👋 Operari: <?php echo $_SESSION['user_nom']." ".$_SESSION['user_cognoms'] ?></span>
            <a href="logout.php" class="logout">Tancar Sessió</a>
        </div>
    </aside>
    <main class="content">
        <header class="header">
            <h2>Registrar Nova Entrada de Producte</h2>
        </header>
        
        <div class="card form-card">
            <form method="post">
                <div class="form-group">
                    <label for="producte">Producte</label>
                        <?php
                            echo "<select id='producte' name='producte' required>";
                            $productos = mostrarProductes($mysqli);
                            foreach($productos as $producto) {
                                echo "<option value=".$producto['id'].">".$producto['nom']."</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantitat">Quantitat d'Entrada</label>
                    <input type="number" id="quantitat" name="quantitat" min="1" required>
                </div>
                <div class="form-group">
                    <label for="notes">Notes Addicionals (Opcional)</label>
                    <textarea id="notes" name="notes"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-full-width">Registrar Entrada</button>
            </form>
        </div>

        <div class="error-page" style="display: none;">
             <h2>🚫 Accés denegat</h2>
             <p>No tens permisos per accedir a aquesta secció.</p>
             <a href="#" class="btn btn-secondary">Tornar al Panell</a>
        </div>
    </main>
</body>
</html>
