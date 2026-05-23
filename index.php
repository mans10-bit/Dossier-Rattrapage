<?php


require 'connexion.php';



$recherche = ""; 

if (isset($_GET['recherche'])) {
    $recherche = trim($_GET['recherche']);
}

if ($recherche != "") {
    
    $sql  = "SELECT * FROM colis
             WHERE numero_suivi LIKE :recherche
                OR telephone    LIKE :recherche
             ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':recherche' => '%' . $recherche . '%']);
} else {
   
    $sql  = "SELECT * FROM colis ORDER BY id DESC";
    $stmt = $pdo->query($sql);
}


$colis = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Colis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<nav>
    <span class="logo"> Suivi Colis</span>
    <div class="nav-liens">
        <a href="index.php" class="actif">Liste des colis</a>
        <a href="ajouter.php">Ajouter</a>
    </div>
</nav>

<div class="container">
    <h1>Liste des Colis</h1>

 
    <form method="GET" action="index.php" class="form-recherche">
        <input
            type="text"
            name="recherche"
            placeholder=" Rechercher par numéro de suivi ou téléphone..."
            value="<?php echo htmlspecialchars($recherche); ?>"
        >
        <button type="submit" class="btn-recherche">Rechercher</button>

        <?php if ($recherche != ""): ?>
           
            <a href="index.php" class="btn-reset">Effacer</a>
        <?php endif; ?>
    </form>


    <?php if (count($colis) == 0): ?>
       
        <p class="aucun-resultat">Aucun colis trouvé.</p>

    <?php else: ?>
       
        <p class="nb-resultats"><?php echo count($colis); ?> colis trouvé(s)</p>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Numéro de suivi</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Description</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($colis as $index => $c): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><strong><?php echo htmlspecialchars($c['numero_suivi']); ?></strong></td>
                    <td><?php echo htmlspecialchars($c['client']); ?></td>
                    <td><?php echo htmlspecialchars($c['telephone']); ?></td>
                    <td><?php echo htmlspecialchars($c['description']); ?></td>
                    <td>
                       
                        <span class="statut statut-<?php echo strtolower(str_replace(' ', '-', $c['statut'])); ?>">
                            <?php
                            
                            if ($c['statut'] == 'En attente') echo ' ';
                            elseif ($c['statut'] == 'En cours') echo '';
                            elseif ($c['statut'] == 'Livré')    echo ' ';
                            echo htmlspecialchars($c['statut']);
                            ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</div>

</body>
</html>
