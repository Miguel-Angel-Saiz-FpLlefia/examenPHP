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

    function mostrarMovimientosPorId($mysqli){
        $stmt = $mysqli->query("SELECT mv.*, p.* FROM Moviments mv JOIN Productes p ON mv.producte_id = p.id WHERE mv.operari_id = ".$_SESSION['user_id']);
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockMaster - Les Meves Entrades</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    
    <aside class="sidebar operari-sidebar">
        <div class="logo">Operari StockMaster</div>
        <nav class="main-nav">
            <a href="operari_dashboard.php" class="nav-item">📝 Registrar Entrada</a>
            <a href="operari_moviments.php" class="nav-item active">🔍 Les Meves Entrades</a>
            <a href="operari_perfil.php" class="nav-item">👤 Editar Perfil</a>
        </nav>
        <div class="user-info">
            <span>👋 Operari: <?php echo $_SESSION['user_nom']." ".$_SESSION['user_cognoms'] ?></span>
            <a href="logout.php" class="logout">Tancar Sessió</a>
        </div>
    </aside>

    <main class="content">
        <header class="header">
            <h2>Les Meves Entrades Registrades</h2>
            <a href="operari_dashboard.php" class="btn btn-primary">Registrar Nova Entrada</a>
        </header>

        <div class="data-table-container">

            <?php
                $moviments = mostrarMovimientosPorId($mysqli);

                echo "<h3>Operacions d'Entrada de ".$_SESSION['user_nom']." ".$_SESSION['user_cognoms']."</h3>";
                echo "<p>Consulta l'historial de tots els productes que has ingressat al magatzem.</p>";
                echo "<table class='data-table'>
                        <thead>
                            <tr>
                                <th>ID Moviment</th>
                                <th>Data i Hora</th>
                                <th>Producte</th>
                                <th>Quantitat (Entrada)</th>
                                <th>Notes</th>
                                <th>Accions</th>
                            </tr>
                        </thead>
                        <tbody>
                ";
                foreach($moviments as $moviment) {
                    echo 
                    "<tr>
                        <td>".$moviment['sku']."</td>
                        <td>".$moviment['data_hora']."</td>
                        <td>".$moviment['nom']."</td>
                        <td class='status-success'>+".$moviment['quantitat']."</td>
                        <td>".$moviment['notes']."</td>
                        <td><button class='btn btn-edit btn-small'>Detalls</button></td>
                    </tr>";
                }
            ?>
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>