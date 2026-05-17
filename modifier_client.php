<?php
require 'connexion.php';

$id = $_GET['id'];

// Récupérer le client à modifier
$req = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$req->execute([$id]);
$client = $req->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $req = $pdo->prepare("UPDATE clients SET nom=?, prenom=?, email=?, telephone=? WHERE id=?");
    $req->execute([$nom, $prenom, $email, $telephone, $id]);
    header('Location: clients.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Deep Dive - Modifier Client</title>
<link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Rajdhani', sans-serif; background: #070e1a; color: #a8d4f5; min-height: 100vh; }
header { background: #0b1120; border-bottom: 1px solid #1e3a5f; padding: 1rem 2rem; display: flex; align-items: center; gap: 20px; }
.logo { font-family: 'Share Tech Mono', monospace; font-size: 24px; color: #00d4ff; letter-spacing: 4px; }
.logo span { color: #ff6b35; }
.status { font-size: 11px; color: #4d9; background: #0a2a1a; border: 1px solid #1a4a2a; padding: 4px 12px; border-radius: 4px; letter-spacing: 2px; margin-left: auto; }
nav { background: #0d1525; border-bottom: 1px solid #1e3a5f; padding: 0 2rem; display: flex; gap: 4px; }
nav a { display: inline-block; padding: 12px 20px; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; color: #456a8a; text-decoration: none; border-bottom: 2px solid transparent; }
nav a:hover, nav a.active { color: #00d4ff; border-bottom-color: #00d4ff; }
main { padding: 2rem; max-width: 600px; }
.page-title { font-size: 13px; letter-spacing: 3px; color: #456; text-transform: uppercase; font-family: 'Share Tech Mono', monospace; margin-bottom: 1.5rem; }
.page-title span { color: #ff6b35; }
.form-card { background: #0d1c30; border: 1px solid #1e3a5f; border-radius: 8px; padding: 1.5rem; }
.form-group { margin-bottom: 1.2rem; }
label { display: block; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #456a8a; margin-bottom: 6px; font-family: 'Share Tech Mono', monospace; }
input { width: 100%; background: #070e1a; border: 1px solid #1e3a5f; color: #a8d4f5; padding: 10px 14px; border-radius: 4px; font-family: 'Share Tech Mono', monospace; font-size: 13px; outline: none; }
input:focus { border-color: #ff6b35; }
.btn-submit { padding: 10px 28px; background: transparent; border: 1px solid #ff6b35; color: #ff6b35; font-family: 'Rajdhani', sans-serif; font-size: 13px; letter-spacing: 2px; border-radius: 4px; cursor: pointer; }
.btn-submit:hover { background: #2a1000; }
.btn-back { display: inline-block; margin-bottom: 1.5rem; color: #456a8a; text-decoration: none; font-size: 12px; letter-spacing: 2px; }
.btn-back:hover { color: #00d4ff; }
footer { font-family: 'Share Tech Mono', monospace; font-size: 10px; color: #1e3a5f; text-align: center; padding: 2rem; letter-spacing: 2px; }
</style>
</head>
<body>

<header>
    <div class="logo">DEEP<span>/</span>DIVE</div>
    <div style="font-size:11px; color:#2a4a6a; letter-spacing:2px; font-family:'Share Tech Mono',monospace;">SYSTÈME DE RÉSERVATION</div>
    <div class="status">● OPÉRATIONNEL</div>
</header>

<nav>
    <a href="index.php">FLOTTE</a>
    <a href="clients.php" class="active">CLIENTS</a>
    <a href="reservations.php">MISSIONS</a>
    <a href="dashboard.php">TABLEAU DE BORD</a>
</nav>

<main>
    <div class="page-title">// MODIFIER LE CLIENT — <span><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></span></div>
    <a href="clients.php" class="btn-back">← RETOUR AUX CLIENTS</a>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" required value="<?= htmlspecialchars($client['nom']) ?>">
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" required value="<?= htmlspecialchars($client['prenom']) ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($client['email']) ?>">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="<?= htmlspecialchars($client['telephone']) ?>">
            </div>
            <button type="submit" class="btn-submit">ENREGISTRER LES MODIFICATIONS</button>
        </form>
    </div>
</main>

<footer>SYS.VER 2.4.1 // PROFONDEUR MAX: -300M // CONNEXION SÉCURISÉE</footer>

</body>
</html>