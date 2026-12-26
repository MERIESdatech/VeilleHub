<?php
require __DIR__ .'/../config/database.php';


if($_SERVER['REQUEST_METHOD'] === 'POST'){

$id = $_POST['id'];

 $sql = "DELETE FROM apprenants
         WHERE id = ?
         ";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);


header('Location: index.php');

exit;

}