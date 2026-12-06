<?php
session_start();

// Si la session n'existe pas encore, on retourne sur index.php qui crée le tableau initial
if (!isset($_SESSION["persons"])) {
    header('Location: index.php');
    exit;
}

// Ici on lit le tableau depuis la session (slide 125)
$persons = $_SESSION["persons"];

// Ici on calcule $lignes avec count (slide 65) et $points avec une boucle foreach (slide 69)
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points = $points + $p["points"];
}

// Ici on encode les 3 variables $persons, $lignes et $points en JSON avec json_encode
// (vu dans les slides 131 et 132), avec JSON_PRETTY_PRINT pour un affichage lisible
$json = json_encode(array(
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
), JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-page">
        <h2>Console Tableau</h2>

        <!-- Ici on affiche le JSON dans une balise pre avec echo (vu dans les slides 61 et 132) -->
        <pre><?php echo htmlspecialchars($json); ?></pre>

        <!-- Bouton Retour : retour vers index.php (formulaire GET, slides 83 et 84) -->
        <form action="index.php" method="GET">
            <button type="submit" class="btn btn-cancel">Retour</button>
        </form>
    </div>
</body>
</html>