<?php
/* formDelete.php : formulaire de suppression (énoncé slide 9)
   Balise PHP : slide 58 */
session_start();   // slide 125

$persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];   // slide 64 / 130
// Slides 80-89 : $_GET. index.php peut transmettre les lignes cochées : formDelete.php?id=1,3
$idPreRempli = isset($_GET['id']) ? $_GET['id'] : '';
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg-blob blob1"></div><div class="bg-blob blob2"></div><div class="bg-blob blob3"></div>

<main class="card card-small">
    <h1>🗑️ Supprimer</h1>
    <p class="subtitle">Saisissez le numéro de la ligne (ou plusieurs : <b>1,3</b>).</p>

    <?php if ($flash !== null) { // slide 67 ?>
        <div class="toast <?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['text']); ?></div>
    <?php } ?>

    <!-- Rappel visuel des lignes existantes : foreach, slide 69 -->
    <div class="chips">
        <?php foreach ($persons as $i => $p) { ?>
            <span class="chip"><b><?php echo $i + 1; ?></b> <?php echo htmlspecialchars($p['prenom'] . ' ' . $p['nom']); ?></span>
        <?php } ?>
    </div>

    <!-- Slides 90-93 : POST vers deletePerson.php (name exigé : id) -->
    <form action="deletePerson.php" method="post" class="form">
        <label>ID
            <input type="text" name="id" placeholder="ex. 2 ou 1,3" value="<?php echo htmlspecialchars($idPreRempli); ?>" required autofocus>
        </label>
        <div class="actions">
            <a href="index.php" class="btn btn-cancel">Annuler</a>
            <button type="submit" class="btn btn-delete">Supprimer</button>
        </div>
    </form>
</main>
</body>
</html>