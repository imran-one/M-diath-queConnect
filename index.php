<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

// Récupérer les catégories
$sql = "SELECT id, libelle FROM category ORDER BY libelle";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    <hr>

    <h2>Liste des catégories</h2>

    <?php if (count($categories) > 0): ?>

        <ul>
            <?php foreach ($categories as $category): ?>

                <li>
                    <?= htmlspecialchars($category['libelle'], ENT_QUOTES, 'UTF-8') ?>
                </li>

            <?php endforeach; ?>
        </ul>

    <?php else: ?>

        <p>Aucune catégorie disponible.</p>

    <?php endif; ?>

</body>
</html>
