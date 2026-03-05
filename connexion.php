<?php
$servername = "localhost";
$username = "root";
$password = "ALFOU2004";

try{
    $db = new PDO(
        "mysql:host=$servername;dbname=cycles",
        $username, 
        $password
    );

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connexion reussie";
}

catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
}


?>
