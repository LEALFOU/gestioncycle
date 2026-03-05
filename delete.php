<?php
require_once "connexion.php";

require_once "Cycle.php";
$cycleManager = new Cycle($db);

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    
    // Vérifier si le cycle existe
    $cycle = $cycleManager->getById($id);
    
    if ($cycle) {
        // Supprimer le cycle
        if ($cycleManager->delete($id)) {
            $message = "Cycle supprimé avec succès!";
            $success = true;
        } else {
            $message = "Erreur lors de la suppression";
            $success = false;
        }
    } else {
        $message = "Cycle non trouvé";
        $success = false;
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Suppression</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Suppression d'un Cycle</h1>
        
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
        
        <div class="form-actions">
            <a href="index.php" class="btnAdd">Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>