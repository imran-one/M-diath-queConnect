<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$search = trim($_GET['search'] ?? '');
$sql = "SELECT ISBN, titre, auteur, annee, quantity
        FROM ouvrages
        WHERE titre LIKE :search_title
           OR auteur LIKE :search_author
        ORDER BY titre ASC";

$stmt = $pdo->prepare($sql);

$searchTerm = '%' . $search . '%';

$stmt->execute([
    'search_title' => $searchTerm,
    'search_author' => $searchTerm
]);

$ouvrages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - MédiathèqueConnect</title>
</head>

<body>

    <h1>Bienvenue sur MédiathèqueConnect</h1>

    <p>
        Bonjour
        <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <a href="logout.php">Se déconnecter</a>

    <a href="add_ouvrage.php">Ajouter un ouvrage</a>

    <hr>
    <form method="GET" action="index.php">

        <input
            type="text"
            name="search"
            placeholder="Rechercher par titre ou auteur"

            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Rechercher</button>

    </form>
    <h2>Catalogue des ouvrages</h2>

    <?php if (count($ouvrages) > 0): ?>

        <ul>
            <?php foreach ($ouvrages as $ouvrage): ?>

                <li>
                    <strong>
                        <?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </strong>

                    - Auteur :
                    <?= htmlspecialchars($ouvrage['auteur'], ENT_QUOTES, 'UTF-8') ?>

                    - Année :
                    <?= htmlspecialchars((string) $ouvrage['annee'], ENT_QUOTES, 'UTF-8') ?>

                    - Quantité :
                    <?= htmlspecialchars((string) $ouvrage['quantity'], ENT_QUOTES, 'UTF-8') ?>
                </li>

            <?php endforeach; ?>
        </ul>

    <?php else: ?>

        <p>Aucun ouvrage disponible.</p>

    <?php endif; ?>

</body>

</html>