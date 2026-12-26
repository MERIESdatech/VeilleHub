<?php
require __DIR__ .'/../config/database.php';


if($_SERVER['REQUEST_METHOD'] === 'POST'){

$id = $_POST['id'];

 $sql = "DELETE FROM sujets
         WHERE id = ?
         AND id NOT IN (
         SELECT sujet_id FROM presentations)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

if ($stmt->rowCount() === 0){
    header('Location: index.php?error=presented');
    exit;
}

if ($stmt->rowCount() > 0){
    header('Location: index.php?successe=created');
    exit;
}

header('Location: index.php');

exit;

}