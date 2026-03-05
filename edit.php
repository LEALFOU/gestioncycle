<?php
require_once "connexion.php";
require_once "Cycle.php";

$cycle = new Cycle($db);
$message = "";
$cycleData = null;

// Récupérer l'ID depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupérer les données du cycle à modifier
if($id > 0) {
    // Méthode temporaire pour récupérer un cycle
    $sql = "SELECT * FROM cycle WHERE id = ?";
    $req = $db->prepare($sql);
    $req->execute([$id]);
    $cycleData = $req->fetch();
}

// Mettre à jour le cycle
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    
    if(!empty($nom) && $id > 0) {
        // Mettre à jour la classe Cycle avec cette méthode
        $sql = "UPDATE cycle SET nom = :nom WHERE id = :id";
        $req = $db->prepare($sql);
        
        if($req->execute([":nom" => $nom, ":id" => $id])) {
            $message = "Cycle modifié avec succès!";
            header("refresh:2;url=index.php");
        } else {
            $message = "Erreur lors de la modification";
        }
    } else {
        $message = "Le nom ne peut pas être vide";
    }
}

// Si aucun cycle n'est trouvé
if(!$cycleData && $id > 0) {
    $message = "Cycle non trouvé";
    header("refresh:2;url=index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Modifier un cycle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>VOULEZ-VOUS MODIFIER UN CYCLE</h2>
        
        <?php if($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <?php if($cycleData): ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom du cycle:</label>
                <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($cycleData['nom']); ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btnEdit">Modifier</button>
                <a href="index.php" class="btnCancel">Annuler</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>