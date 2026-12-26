<?php

require __DIR__ . '/../config/database.php';


$sql = 'SELECT s.id, s.titre, s.categorie, s.difficulte, f.nom, f.prenom
FROM sujets s
INNER JOIN formateurs f
ON s.formateur_id = f.id';


$sujet = $pdo->query($sql)->fetchAll();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->

<?php if (isset($_GET['success']) && $_GET['success'] === 'created'):?>
<div class="alert alert-success">Le sujet a bien été enregistré.</div>
<?php endif;?>



<!-- Message de succès super itm -->
<?php if (isset($_GET['successe']) && $_GET['successe'] === 'created'):?>
<div class="alert alert-success">Le sujet a bien été supprimé.</div>
<?php endif;?>

<!-- Message d'erreur -->
 <?php if (isset($_GET['error']) && $_GET['error'] === 'presented'):?>
<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>
<?php endif;?>
<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
    <tbody>
    <?php foreach ($sujet as $sjt): ?>

    <?php
    if ($sjt['difficulte'] == 1) {
        $label = 'Facile';
        $class = 'badge-green';
    } elseif ($sjt['difficulte'] == 2) {
        $label = 'Moyen';
        $class = 'badge-amber';
    } elseif ($sjt['difficulte'] == 3) {
        $label = 'Difficile';
        $class = 'badge-red';
    }
    ?>

    <tr>
        <td><?= htmlspecialchars($sjt['titre']) ?></td>

        <td>
            <span class="badge">
                <?= htmlspecialchars($sjt['categorie']) ?>
            </span>
        </td>

        <td>
            <span class="badge <?= $class ?>">
                <?= htmlspecialchars($label) ?>
            </span>
        </td>

        <td><?= htmlspecialchars($sjt['nom']." ".$sjt['prenom']) ?></td>

        <td class="actions">
            <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= $sjt['id'] ?>">Modifier</a>

            <form method="post" action="delete.php">
                <input type="hidden" name="id" value="<?= $sjt['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('supprimer ce sujet?')">Supprimer</button>
            </form>
        </td>
    </tr>

    <?php endforeach; ?>
</tbody>
            

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
<script>
    setTimeout(() => {
        const messageF = document.querySelector('.alert')


        if(messageF){
            messageF.style.display = 'none';
        }
        
    }, 3000);
</script>
</body>
</html>


