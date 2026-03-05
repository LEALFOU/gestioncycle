<?php
require_once "connexion.php";
require_once "Cycle.php";
$cycle1 = new Cycle($db);
$listes = $cycle1->lire();

// var_dump($liste);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <a href="add.php"><button class="btnAdd">Nouveau</button></a>
    <table>
        <tr>
            <th>ID</th>
            <th>NOM</th>
            <th colspan = "2">ACTION</th>
        </tr>
        <?php foreach ($listes as $liste){ ?>
            <tr>
                <td><?php echo $liste["id"]; ?></td>
                <td><?php echo $liste["nom"]; ?></td>
                <td><a href="edit.php?id=<?php echo $liste["id"]; ?>"><button class="btnEdit">Modifier</button></a></td>
                <td><a href="delete.php?id=<?php echo $liste["id"] ?>"><button class="btnDelete">Supprimer</button></a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>