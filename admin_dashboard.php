<?php
    include_once("./config/config.php");
    session_start();
    if(!isset($_SESSION['user_role'])) {
        header('Location: ./login.php');
        exit();
    }

    if($_SESSION['user_role'] === "operari") {
        header('Location: ./errorPermisos.php');
    }

    function mostrarProductes($mysqli) {
        $stmt = $mysqli->query("SELECT * FROM Productes");
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockMaster - Gestió de Productes</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    
    <aside class="sidebar">
        <div class="logo">StockMaster Industrial</div>
        <nav class="main-nav">
            <a href="admin_dashboard.php" class="nav-item active">📦 Gestió de Productes</a>
            <a href="admin_moviments.php" class="nav-item">📈 Gestió de Moviments</a>
            <a href="admin_proveidors.php" class="nav-item">🚚 Gestió de Proveïdors</a>
        </nav>
        <div class="user-info">
            <span>👋 Admin User</span>
            <a href="logout.php" class="logout">Tancar Sessió</a>
        </div>
    </aside>

    <main class="content">
        <header class="header">
            <h2>Gestió i Stock de Productes</h2>
            <a href="admin_producte_nou.php"><button class="btn btn-success">+ Nou Producte</button></a>
        </header>

        <div class="data-table-container">
            <h3>Stock Actual i Referències</h3>
            <p>Taula amb el control de l'stock actual i accions de CRUD.</p>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>sku</th>
                        <th>nom</th>
                        <th>descripcio</th>
                        <th>unitat_mesura</th>
                        <th>stock_Actual</th>
                        <th>stock_minim</th>
                        <th>proveidor_id</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $productos = mostrarProductes($mysqli);

                        foreach($productos as $producto) {
                            echo "
                                <tr>
                                    <td>".$producto['id']."</td>
                                    <td>".$producto['sku']."</td>
                                    <td>".$producto['nom']."</td>
                                    <td class='status-success'>".$producto['descripcio']."</td>
                                    <td>".$producto['unitat_mesura']."</td>
                                    <td>".$producto['stock_actual']."</td>
                                    <td>".$producto['stock_minim']."</td>
                                    <td>".$producto['proveidor_id']."</td>
                                    <td>
                                        <a href='admin_producte_editar.php?id=".$producto['id']."'><button class='btn btn-edit btn-small'>Editar</button></a>
                                        <button class='btn btn-delete btn-small'>Eliminar</button>
                                    </td>
                                </tr>
                            ";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>