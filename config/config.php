<?php
    $hostname = "mysql-miguelangelsaiz.alwaysdata.net";
    $username = "439218";
    $password = "Miguel1014";
    $db_name = "miguelangelsaiz_stockmaster";

    $mysqli = new mysqli($hostname, $username, $password, $db_name);

    if($mysqli->connect_errno) {
        die("Error al conectar con la base de datos");
    }
?>