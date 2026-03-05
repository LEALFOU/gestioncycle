<?php
require_once "connexion.php";
require_once "Cycle.php";
$cycle = new Cycle($db);

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    
    if (!empty($nom)) {
        if ($cycle->create($nom)) {
            $message = "Cycle ajouté avec succès!";
            $success = true;
        } else {
            $message = "Erreur lors de l'ajout du cycle";
        }
    } else {
        $message = "Le nom du cycle ne peut pas être vide";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter un Cycle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>VOULEZ-VOUS AJOUTER UN CYCLE?</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
                <?php if ($success): ?>
                    <br><a href="index.php">Voir la liste</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom du Cycle:</label>
                <input type="text" id="nom" name="nom"  
                    placeholder="Ex: DUT1, Licence, Master...">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btnAdd">Ajouter</button>
                <a href="index.php" class="btnCancel">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>