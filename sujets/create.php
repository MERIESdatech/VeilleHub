
<?php
require __DIR__ . '/../config/database.php';

$erreurs = [];

$titre = '';
$categorie = '';
$difficulte = '';
$formateur_id = '';
$description = '';

$formateurs = $pdo->query("SELECT * FROM formateurs")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $categorie = $_POST['categorie'];
    $difficulte = $_POST['difficulte'];
    $formateur_id = $_POST['formateur_id'];
    $description = trim($_POST['description']);

    if (empty($titre)) {
        $erreurs[] = "Le titre est obligatoire.";
    }

    if (!in_array($categorie, ['front', 'back', 'bdd', 'outils', 'soft_skills'])) {
        $erreurs[] = "Veuillez choisir une catégorie.";
    }

    if (!in_array($difficulte, ['1', '2', '3'])) {
        $erreurs[] = "Veuillez choisir une difficulté.";
    }

    if (!in_array($formateur_id, array_column($formateurs, 'id'))) {
        $erreurs[] = "Veuillez choisir un formateur.";
    }

    if (empty($erreurs)) {

        $sql = "INSERT INTO sujets
                (titre, categorie, difficulte, description, formateur_id)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $titre,
            $categorie,
            $difficulte,
            $description,
            $formateur_id
        ]);


        header('Location: index.php?success=created');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>

<main class="container">

<div class="page-head">
    <div>
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="index.php">← Retour à la liste</a>
</div>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-error">
        Merci de corriger les erreurs suivantes :
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="card">

    <form class="form" method="POST" action="" novalidate>

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre"
                   value="<?= htmlspecialchars($titre) ?>"
                   placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front" <?= $categorie === 'front' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back" <?= $categorie === 'back' ? 'selected' : '' ?>>Backend</option>
                    <option value="bdd" <?= $categorie === 'bdd' ? 'selected' : '' ?>>Base de données</option>
                    <option value="outils" <?= $categorie === 'outils' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft_skills" <?= $categorie === 'soft_skills' ? 'selected' : '' ?>>Soft skills</option>
                </select>
            </div>

            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1" <?= $difficulte === '1' ? 'selected' : '' ?>>1 · Facile</option>
                    <option value="2" <?= $difficulte === '2' ? 'selected' : '' ?>>2 · Moyen</option>
                    <option value="3" <?= $difficulte === '3' ? 'selected' : '' ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>

                <?php foreach ($formateurs as $formateur): ?>
                    <option value="<?= $formateur['id'] ?>"
                        <?= $formateur_id == $formateur['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($formateur['prenom'] . ' ' . $formateur['nom']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"
                      placeholder="Ce que la veille doit couvrir…"><?= htmlspecialchars($description) ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="index.php">Annuler</a>
        </div>

    </form>
</section>

</main>

<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>

</body>
</html>
