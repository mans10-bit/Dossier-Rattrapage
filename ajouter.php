<?php

require 'connexion.php';

$message = ""; 


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $numero_suivi = trim($_POST['numero_suivi']);
    $client       = trim($_POST['client']);
    $telephone    = trim($_POST['telephone']);
    $description  = trim($_POST['description']);
    $statut       = trim($_POST['statut']);

    
   if ($numero_suivi == "" || $client == "" || $telephone == "" || $description == "" || $statut == "") {
    $message = '<p class="erreur">Veuillez remplir tous les champs.</p>';

} elseif (!preg_match('/^(70|75|76|77|78|33)[0-9]{7}$/', $telephone)) {
    $message = '<p class="erreur"> Numéro de téléphone invalide. Il doit contenir 9 chiffres et commencer par 70, 75, 76, 77, 78 ou 33.</p>';
    } else {
        
        $sql = "INSERT INTO colis (numero_suivi, client, telephone, description, statut)
                VALUES (:numero_suivi, :client, :telephone, :description, :statut)";

        $stmt = $pdo->prepare($sql);

        
        $stmt->execute([
            ':numero_suivi' => $numero_suivi,
            ':client'       => $client,
            ':telephone'    => $telephone,
            ':description'  => $description,
            ':statut'       => $statut
        ]);

        $message = '<p class="succes">Colis ajouté avec succès !</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Colis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<nav>
    <span class="logo"> Suivi Colis</span>
    <div class="nav-liens">
        <a href="index.php">Liste des colis</a>
        <a href="ajouter.php" class="actif">Ajouter</a>
    </div>
</nav>

<div class="container">
    <h1>Ajouter un Nouveau Colis</h1>


    <?php echo $message; ?>

    <!-- Formulaire d'ajout -->
    <form method="POST" action="ajouter.php">

        <div class="champ">
            <label for="numero_suivi">Numéro de suivi :</label>
            <input type="text" id="numero_suivi" name="numero_suivi" placeholder="Ex: COL-2024-001" required>
        </div>

        <div class="champ">
            <label for="client">Nom du client :</label>
            <input type="text" id="client" name="client" placeholder="Ex: Moussa Diallo" required>
        </div>

        <div class="champ">
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone" 
       placeholder="Ex: 77 123 45 67" 
       pattern="^(70|75|76|77|78|33)[0-9]{7}$"
       title="Numéro invalide. Exemple valide : 771234567"
       maxlength="9"
       required>
        </div>

        <div class="champ">
            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="3" placeholder="Ex: Téléphone portable, emballage fragile" required></textarea>
        </div>

        <div class="champ">
            <label for="statut">Statut :</label>
            <select id="statut" name="statut" required>
                <option value="">-- Choisir un statut --</option>
                <option value="En attente">En attente</option>
                <option value="En cours">En cours</option>
                <option value="Livré">Livré</option>
            </select>
        </div>

        <button type="submit" class="btn-ajouter"> Enregistrer le colis</button>
    </form>
</div>

</body>
</html>
