<?php
require __DIR__ .'/../config/database.php';

$sql = 'SELECT id, nom, prenom, email, classe 
FROM apprenants';

$appre = $pdo->query($sql)->fetchAll();


?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
 <?php if(isset($_GET['error']) && $_GET['error']==='created'):?>
<div class="alert alert-success">L'apprenant a bien été enregistré.</div>
<?php endif;?>
<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($appre as $app):?>

                <?php 
                    if($app['classe'] == 'A1'){
                        $lable = 'A1';
                        $class = 'badge-green';
                    }elseif($app['classe'] == 'A2'){
                        $lable = 'A2';
                        $class = 'badge-amber';
                    }
                    
                    ?>
            <tr>
                <td><?=htmlspecialchars($app['nom'])?></td>
                <td><?=htmlspecialchars($app['prenom'])?></td>
                <td><?=htmlspecialchars($app['email'])?></td>
                <td><span class="badge <?=$class?>" ><?=htmlspecialchars($lable)?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=1">Modifier</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?=$app['id']?>">
                        <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('supprimer cette apprenant ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
          <?php endforeach;?>
        </tbody>
    </table>
</section>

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
