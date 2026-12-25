<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$error = '';
$success = '';
$isbn = trim($_POST['isbn'] ?? '');
$titre = trim($_POST['titre'] ?? '');
$auteur = trim($_POST['auteur'] ?? '');
$annee = $_POST['annee'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$selectedCategories = $_POST['categories'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!is_array($selectedCategories)) {
        $selectedCategories = [];
    }

    if (
        $isbn === '' ||
        $titre === '' ||
        $auteur === '' ||
        $annee === '' ||
        $quantity === ''
    ) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (strlen($isbn) !== 13) {
        $error = "L'ISBN doit contenir exactement 13 caractères.";
    } elseif (
        filter_var($annee, FILTER_VALIDATE_INT) === false ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        (int) $annee <= 0 || (int) $annee > (int) date('Y') || (int) $quantity < 0
    ) {
        $error = "L'année et la quantité doivent être des nombres entiers valides.";
    } else {
        if (empty($selectedCategories)) {
            $error = "Veuillez choisir au moins une catégorie.";
        }

        if ($error === '') {
            $sql = "SELECT isbn FROM ouvrages WHERE isbn = :isbn";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'isbn' => $isbn
            ]);

            if ($stmt->fetch()) {
                $error = "Cet ISBN existe déjà.";
            }
            if ($error === '') {
                $sql = "SELECT id FROM categories WHERE id = :id";
                $stmt = $pdo->prepare($sql);

                foreach ($selectedCategories as $categoryId) {

                    if (filter_var($categoryId, FILTER_VALIDATE_INT) === false) {
                        $error = "Une catégorie sélectionnée est invalide.";
                        break;
                    }

                    $stmt->execute([
                        'id' => $categoryId
                    ]);

                    if (!$stmt->fetch()) {
                        $error = "Une catégorie sélectionnée est invalide.";
                        break;
                    }
                }
            }
        }
        if ($error === '') {
            try {
                $pdo->beginTransaction();

                $sql = "INSERT INTO ouvrages (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                VALUES (:titre, :auteur, :isbn, :annee, :quantity)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'isbn' => $isbn,
                    'titre' => $titre,
                    'auteur' => $auteur,
                    'annee' => $annee,
                    'quantity' => $quantity
                ]);
                $ouvrageId = $pdo->lastInsertId();
                $sqlCategory = "INSERT INTO ouvrage_categorie (ouvrage_id, categorie_id)
                VALUES (:ouvrage_id, :categorie_id)";

                $stmtCategory = $pdo->prepare($sqlCategory);

                foreach ($selectedCategories as $categoryId) {
                    $stmtCategory->execute([
                        'ouvrage_id' => $ouvrageId,
                        'categorie_id' => $categoryId
                    ]);
                }
                $pdo->commit();
                $success = "Ouvrage ajouté avec succès !";
            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = "Une erreur est survenue lors de l'ajout.";
            }
        }
    }
}


$sql = "SELECT id, libelle FROM categories ORDER BY libelle ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un ouvrage</title>
</head>

<body>

    <h1>Ajouter un ouvrage</h1>
    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <p><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="add_ouvrage.php">

        <label for="isbn">ISBN :</label>
        <input type="text" id="isbn" name="isbn" maxlength="13" minlength="13" value="<?= htmlspecialchars($isbn, ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>

        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>

        <label for="auteur">Auteur :</label>
        <input type="text" id="auteur" name="auteur" value="<?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>

        <label for="annee">Année :</label>
        <input type="number" id="annee" name="annee" min="1" value="<?= htmlspecialchars((string) $annee, ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>

        <label for="quantity">Quantité :</label>
        <input type="number" id="quantity" name="quantity" min="0" value="<?= htmlspecialchars((string) $quantity, ENT_QUOTES, 'UTF-8') ?>" required>

        <br><br>
        <h3>Catégories :</h3>

        <?php foreach ($categories as $category): ?>

            <label>
                <input
                    type="checkbox"
                    name="categories[]"
                    value="<?= $category['id'] ?>"
                    <?= in_array((string) $category['id'], $selectedCategories, true) ? 'checked' : '' ?>>

                <?= htmlspecialchars($category['libelle'], ENT_QUOTES, 'UTF-8') ?>
            </label>

            <br>

        <?php endforeach; ?>
        <button type="submit">Ajouter</button>

    </form>

</body>

</html>