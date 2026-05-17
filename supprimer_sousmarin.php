<?php
require 'connexion.php';

$id = $_GET['id'];
$req = $pdo->prepare("DELETE FROM sous_marins WHERE id = ?");
$req->execute([$id]);

header('Location: index.php');
exit;
?>