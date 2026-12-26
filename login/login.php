<?php
session_start();
require __DIR__ .'/../config/database.php';

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

if(empty(trim($email)) || empty($password)){
   echo 'Tous les champs sont obligatoires';
}else{

$sql = 'SELECT formateurs.* , users.password FROM formateurs
INNER JOIN users ON users.formateur_id = formateurs.id
WHERE formateurs.email = ?';

$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$formateur = $stmt->fetch();

if($formateur && password_verify($password, $formateur['password'])){
       
     $_SESSION['formateur_id']=$formateur['id'];
     $_SESSION['formateur_nom']=$formateur['nom'];

     header('Location: /index.php');
     exit;

}else{
    echo 'email ou mot de pass incorrect';
}



}




}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>veillhub-login</title>
    <link rel="stylesheet" href="/assets/login.css">
</head>
<body>
    <form action="login.php" method="POST">
    <div class="login-container">
    <div class="login-box">

        <h1>Welcome Back</h1>
        <p>Connectez-vous à votre compte</p>

        <form action="login.php" method="POST">

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" name="login">Se connecter</button>

        </form>

    </div>
</div>
</body>
</html>