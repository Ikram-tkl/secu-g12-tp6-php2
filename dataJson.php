<?php
/* dataJson.php : affiche en JSON les 3 variables $persons, $lignes, $points (énoncé slide 10)
   Balise PHP : slide 58 */
session_start();   // slide 125

// Si la session n'a pas encore été initialisée (accès direct), on retourne à index.php
if (!isset($_SESSION['persons'])) {                     // slides 67 + 130
    header('Location: index.php');
    exit;
}

$persons = $_SESSION['persons'];                        // slide 64
$lignes  = count($persons);                             // slide 65
$points  = array_reduce($persons, fn($acc, $p) => $acc + $p['points'], 0);   // slides 65 + 72

// Slides 131-132 : json_encode, avec JSON_PRETTY_PRINT pour un affichage lisible
$json = json_encode(['data' => $persons, 'lignes' => $lignes, 'points' => $points], JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Console Tableau · JSON</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg-blob blob1"></div><div class="bg-blob blob2"></div><div class="bg-blob blob3"></div>

<main class="card">
    <h1>🖥️ Console Tableau</h1>
    <p class="subtitle">Contenu du tableau encodé en JSON (<code>$persons</code>, <code>$lignes</code>, <code>$points</code>)</p>

    <div class="terminal">
        <div class="terminal-bar"><i></i><i></i><i></i><span>dataJson.php</span></div>
        <!-- slide 131 : <pre> pour conserver l'indentation du JSON ; echo : slide 61 -->
        <pre><?php echo htmlspecialchars($json); ?></pre>
    </div>

    <div class="actions">
        <a href="index.php" class="btn btn-console">Retour</a>
    </div>
</main>
</body>
</html>