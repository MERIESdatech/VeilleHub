<?php

session_start();

if(!isset($_SESSION['formateur_id'])){
    header('Location: /login/login.php');
    exit;
}

require __DIR__ . '/config/database.php';

$topQeury = 'SELECT a.nom, a.prenom, p.note 
FROM apprenants as a 
LEFT JOIN presentations as p 
ON p.apprenant_id = a.id 
ORDER BY p.note DESC
LIMIT 3';

$presentations = 'SELECT s.categorie, COUNT(p.id) AS total
FROM sujets AS s
INNER JOIN presentations AS p
ON p.sujet_id = s.id
GROUP BY s.categorie';

$moyenSujet = 'SELECT s.titre, ROUND(AVG(p.note)) as moyenne 
FROM sujets as s 
LEFT JOIN presentations as p
ON p.sujet_id = s.id
WHERE p.note IS NOT NULL
GROUP BY s.titre';

$apprNon = 'SELECT a.nom, a.prenom, p.apprenant_id
FROM apprenants as a 
LEFT JOIN presentations as p
ON p.apprenant_id = a.id
WHERE  p.apprenant_id is NULL';

$sjtNon = 'SELECT s.titre, s.difficulte, p.sujet_id 
FROM sujets as s
LEFT JOIN presentations as p 
ON p.sujet_id = s.id 
WHERE p.sujet_id IS NULL';

 
$top = $pdo->query($topQeury)->fetchAll();

$pres = $pdo->query($presentations)->fetchAll();

$myn = $pdo->query($moyenSujet)->fetchAll();

$app = $pdo->query($apprNon)->fetchAll();

$sjt = $pdo->query($sjtNon)->fetchAll();

$appren = $pdo->query('SELECT COUNT(*) FROM apprenants')->fetchColumn();

$sujet = $pdo->query('SELECT COUNT(*) FROM sujets')->fetchColumn();

$presenta = $pdo->query('SELECT COUNT(*) FROM presentations')->fetchColumn();

$notemyn = $pdo->query('SELECT ROUND(AVG(note), 2) FROM presentations')->fetchColumn();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.php">Apprenants</a>
            <a href="presentations/index.php">Présentations</a>
            <button id='logout'>Deconnexion</button>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?=$appren?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=$sujet?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=$presenta?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=$notemyn?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach($myn as $moyen): ?>
            <li><span><?=htmlspecialchars($moyen['titre'])?></span><strong><?=$moyen['moyenne']?></strong></li>
             <?php endforeach;?>
        </ul>
    </section>

    

<section class="card">
    <h2>Top 3 des apprenants</h2>
    <ul class="list">
        <?php foreach($top as $i => $toop): ?>
            <li>
                <span><?= $i + 1 ?>. <?= htmlspecialchars($toop['nom']." ".$toop['prenom']) ?></span>
                <strong><?= $toop['note'] ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
</section>



    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">

        <?php foreach($pres as $presentation):?>
            <li><span><?=htmlspecialchars($presentation['categorie'])?></span><strong><?=$presentation['total']?></strong></li>
         <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($sjt as $sj):?>
            <li><span><?=htmlspecialchars($sj['titre'])?></span><span class="badge badge-red">difficile</span></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($app as $ap): ?>
            <li><span><?=htmlspecialchars($ap['nom']." ".$ap['prenom'])?></span><span class="badge badge-red">0 présentation</span></li>
            <?php endforeach;?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
