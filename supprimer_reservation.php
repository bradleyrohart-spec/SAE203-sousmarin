<?php
require 'connexion.php';

$id = $_GET['id'];
$req = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
$req->execute([$id]);

header('Location: reservations.php');
exit;
?>