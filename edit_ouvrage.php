<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$error = '';
$isbn = trim($_GET['isbn'] ?? '');

if ($isbn === '') {
    $error = "ISBN invalide.";
}

if ($error === '') {

    $sql = "SELECT isbn AS ISBN, titre, auteur,
                   annee_publication AS annee,
                   nombre_exemplaires AS quantity
            FROM ouvrages
            WHERE isbn = :isbn";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'isbn' => $isbn
    ]);

    $ouvrage = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ouvrage) {
        $error = "Ouvrage introuvable.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {

    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $annee = $_POST['annee'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    
    if (
        $titre === '' ||
        $auteur === '' ||
        $annee === '' ||
        $quantity === ''
    ) {

        $error = "Tous les champs sont obligatoires.";

    } elseif (
        filter_var($annee, FILTER_VALIDATE_INT) === false ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        (int) $annee <= 0 ||
        (int) $quantity < 0
    ) {

        $error = "L'année ou la quantité est invalide.";

    } else {

        $sql = "UPDATE ouvrages
                SET titre = :titre,
                    auteur = :auteur,
                    annee_publication = :annee,
                    nombre_exemplaires = :quantity
                WHERE isbn = :isbn";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'titre' => $titre,
            'auteur' => $auteur,
            'annee' => $annee,
            'quantity' => $quantity,
            'isbn' => $isbn
        ]);

        header('Location: index.php');
        exit;
    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier un ouvrage</title>
</head>

<body>

    <h1>Modifier un ouvrage</h1>

    <a href="index.php">Retour au catalogue</a>

    <?php if ($error !== ''): ?>

        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

    <?php elseif (isset($ouvrage)): ?>

        <form method="POST" action="edit_ouvrage.php?isbn=<?= urlencode($isbn) ?>">

            <label for="titre">Titre :</label>

            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <br><br>

            <label for="auteur">Auteur :</label>

            <input
                type="text"
                id="auteur"
                name="auteur"
                value="<?= htmlspecialchars($ouvrage['auteur'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <br><br>

            <label for="annee">Année :</label>

            <input
                type="number"
                id="annee"
                name="annee"
                min="1"
                value="<?= htmlspecialchars((string) $ouvrage['annee'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <br><br>

            <label for="quantity">Quantité :</label>

            <input
                type="number"
                id="quantity"
                name="quantity"
                min="0"
                value="<?= htmlspecialchars((string) $ouvrage['quantity'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <br><br>

            <button type="submit">Enregistrer les modifications</button>

        </form>

    <?php endif; ?>

</body>

</html>
