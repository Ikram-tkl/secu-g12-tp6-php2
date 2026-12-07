<?php
/* formAdd.php : formulaire d'insertion (énoncé slide 8)
   Balise PHP : slide 58 */
session_start();   // slide 125 : récupérer la session (message d'erreur + anciennes valeurs)

// Valeurs précédemment saisies si la validation a échoué (superglobale $_SESSION : slide 76)
$old   = isset($_SESSION['old']) ? $_SESSION['old'] : ['nom' => '', 'prenom' => '', 'points' => ''];  // ternaire slide 130
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['old'], $_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg-blob blob1"></div><div class="bg-blob blob2"></div><div class="bg-blob blob3"></div>

<main class="card card-small">
    <h1>➕ Ajouter une personne</h1>
    <p class="subtitle">Remplissez les champs puis validez.</p>

    <?php if ($flash !== null) { // slide 67 ?>
        <div class="toast <?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['text']); ?></div>
    <?php } ?>

    <!-- Slides 90-93 : envoi avec POST vers la page de traitement addPerson.php (names exigés : nom, prenom, points) -->
    <form action="addPerson.php" method="post" class="form">
        <label>Nom
            <input type="text" name="nom" placeholder="ex. Benali" value="<?php echo htmlspecialchars($old['nom']); ?>" required autofocus>
        </label>
        <label>Prénom
            <input type="text" name="prenom" placeholder="ex. Amine" value="<?php echo htmlspecialchars($old['prenom']); ?>" required>
        </label>
        <label>Points
            <input type="number" name="points" min="0" placeholder="ex. 12" value="<?php echo htmlspecialchars($old['points']); ?>" required>
        </label>
        <div class="actions">
            <a href="index.php" class="btn btn-cancel">Annuler</a>
            <button type="submit" class="btn btn-add">Ajouter</button>
        </div>
    </form>
</main>
</body>
</html>