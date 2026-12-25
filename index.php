<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$search = trim($_GET['search'] ?? '');
$sql = "SELECT isbn AS ISBN, titre, auteur,
               annee_publication AS annee,
               nombre_exemplaires AS quantity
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

        <table border="1">

            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Quantité</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($ouvrages as $ouvrage): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($ouvrage['ISBN'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($ouvrage['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($ouvrage['auteur'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) $ouvrage['annee'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) $ouvrage['quantity'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <a href="edit_ouvrage.php?isbn=<?= urlencode($ouvrage['ISBN']) ?>">
    Modifier
</a>
                            <a href="suprission.php?isbn=<?= urlencode($ouvrage['ISBN']) ?>">
    Supremmer
</a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>Aucun ouvrage disponible.</p>

    <?php endif; ?>

</body>

</html>