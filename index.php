<?php
/* ============================================================
   index.php : page principale du TP6 (affichage du tableau)
   Balise ouvrante PHP : slide 58 | Commentaires (// ou # sur une ligne, bloc multi-lignes) : slide 59
   ============================================================ */

// Slide 125 : on lance la session AVANT toute balise HTML.
// Les sessions permettent aux variables d'être modifiées depuis une autre page (slides 117-128, énoncé TP slide 8).
session_start();

// Slides 80-89 ($_GET) + slide 128 (session_destroy) : lien "Réinitialiser" => index.php?reset=1
if (isset($_GET['reset'])) {            // isset : slide 130 | condition if : slide 67
    session_destroy();                  // destruction volontaire de la session : slide 128
    header('Location: index.php');      // redirection : énoncé TP slide 8
    exit;
}

// Slide 64 : tableau associatif $persons (attributs nom, prenom, points), déclaré ici comme demandé (énoncé slide 7).
// On l'initialise une seule fois, puis il vit dans $_SESSION (slide 76 : superglobale, slide 125 : stockage en session).
if (!isset($_SESSION['persons'])) {     // slide 67 (condition) + slide 130 (isset)
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}
$persons = $_SESSION['persons'];        // slide 64 : tableau associatif

// Slide 65 : count() donne le nombre de lignes
$lignes = count($persons);
// Slide 65 : array_reduce avec une arrow function (slide 72) => total des points
$points = array_reduce($persons, fn($acc, $p) => $acc + $p['points'], 0);

// Message "flash" (succès / erreur) laissé par les autres pages dans la session
// Ternaire : slide 130 | $_SESSION : slide 76
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);              // le message ne s'affiche qu'une fois
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des personnes · TP6 PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg-blob blob1"></div><div class="bg-blob blob2"></div><div class="bg-blob blob3"></div>

<main class="card">
    <header class="app-header">
        <div>
            <h1>👥 Gestion des personnes</h1>
            <p class="subtitle">Application PHP côté serveur · données conservées en session</p>
        </div>
        <span class="hint">💡 Double-clic sur une cellule pour la modifier</span>
    </header>

    <?php
    // Slide 67 : condition if. Slide 61 : echo. Slides 27-28 : PHP mélangé au HTML.
    if ($flash !== null) {
        echo '<div class="toast ' . $flash['type'] . '">' . htmlspecialchars($flash['text']) . '</div>';
    }
    ?>

    <div class="table-wrap">
    <table id="tablePersons">
        <thead>
            <tr>
                <th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th>
                <th>Select <input type="checkbox" id="checkAll" title="Tout sélectionner"></th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Slide 69 : boucle foreach clé => valeur. Slide 28 : une ligne <tr> générée dynamiquement par PHP.
        // La colonne N° est CALCULÉE dynamiquement ($index + 1, opérateur + : slide 66), donc toujours correcte.
        foreach ($persons as $index => $person) {
            $num = $index + 1;
            // Part des points (en %) pour la barre visuelle : ternaire slide 130, opérateurs slide 66, cast slide 62
            $pct = $points > 0 ? (int) round($person['points'] * 100 / $points) : 0;
            // Initiale pour l'avatar : substr + strtoupper (slide 130)
            $init = strtoupper(substr($person['nom'], 0, 1));
        ?>
            <!-- Classes exigées (énoncé slide 6) : row / col_number, col_text, col_text, col_number, col_chkbox -->
            <tr class="row">
                <td class="col_number"><?php echo $num; ?></td>
                <td class="col_text" data-champ="nom" data-id="<?php echo $num; ?>" data-initial="<?php echo htmlspecialchars($init); ?>"><?php echo htmlspecialchars($person['nom']); ?></td>
                <td class="col_text" data-champ="prenom" data-id="<?php echo $num; ?>"><?php echo htmlspecialchars($person['prenom']); ?></td>
                <td class="col_number" data-champ="points" data-id="<?php echo $num; ?>" style="--pct:<?php echo $pct; ?>%"><?php echo $person['points']; ?></td>
                <td class="col_chkbox"><input type="checkbox" value="<?php echo $num; ?>" aria-label="Sélectionner la ligne <?php echo $num; ?>"></td>
            </tr>
        <?php } // fin du foreach (slide 69) ?>
        <?php if ($lignes === 0) { // slide 67 ?>
            <tr class="empty"><td colspan="5">Aucune personne pour le moment. Cliquez sur « Ajouter » ✨</td></tr>
        <?php } ?>
        </tbody>
    </table>
    </div>

    <!-- Résumé du tableau : ids exigés p1 et p3 (énoncé slide 6) -->
    <div class="summary">
        <span id="p1"><?php echo $lignes; ?> ligne(s)</span>
        <span id="p3">Total point(s)= <?php echo $points; ?></span>
    </div>

    <!-- Boutons de contrôle : chaque bouton mène vers une autre page PHP (énoncé slides 8-10) -->
    <div class="actions">
        <a href="index.php?reset=1" id="btnReset" class="btn btn-ghost">↺ Réinitialiser</a>
        <a href="dataJson.php" class="btn btn-console">Console Tableau</a>
        <a href="formDelete.php" id="btnDelete" class="btn btn-delete">Supprimer</a>
        <a href="formAdd.php" class="btn btn-add">Ajouter</a>
    </div>
</main>

<script src="script.js"></script>
</body>
</html>