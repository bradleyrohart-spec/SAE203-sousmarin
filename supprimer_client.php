<?php
require 'connexion.php';

$id = $_GET['id'];
$req = $pdo->prepare("DELETE FROM clients WHERE id = ?");
$req->execute([$id]);

header('Location: clients.php');
exit;
?>