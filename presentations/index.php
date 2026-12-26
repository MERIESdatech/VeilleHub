<?php
 require __DIR__ .'/../config/database.php';

 $sql = 'SELECT a.nom, a.prenom, s.titre, p.id, p.note, p.date_presentation, p.feedback
FROM apprenants AS a
LEFT JOIN presentations AS p
    ON p.apprenant_id = a.id
LEFT JOIN sujets AS s
    ON p.sujet_id = s.id';

$present = $pdo->query($sql)->fetchAll();




?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<?php if(isset($_GET['succes']) && $_GET['succes']==='created'):?>
<div class="alert alert-success">La présentation a bien été enregistrée.</div>
<?php endif;?>
<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

         <?php foreach($present as $pres):?>
            <tr>
                <td><?=$pres['date_presentation'] ?? 'N/A'?></td>
                <td><?=htmlspecialchars($pres['nom']." ".$pres['prenom'])?></td>
                <td><?=htmlspecialchars($pres['titre']?? 'Aucun sujet')?></td>
                <td><span class="badge badge-green"><?=($pres['note'] ?? 'en cours'). "/ 20" ?> </span></td>
                <td><?=htmlspecialchars($pres['feedback']??'N/A')?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?=$pres['id']?>">Noter</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?=$pres['id']?>">
                        <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('supprimer cette presentation?')">Supprimer</button>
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
    const message = document.querySelector('.alert')
      

    if(message){
        message.style.display = 'none';  
     }
     

  }, 3000);


</script>
       
</body>
</html>
