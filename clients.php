<?php
require 'connexion.php';

$req = $pdo->query("SELECT * FROM clients");
$clients = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Deep Dive - Clients</title>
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
main { padding: 2rem; }
.page-title { font-size: 13px; letter-spacing: 3px; color: #456; text-transform: uppercase; font-family: 'Share Tech Mono', monospace; margin-bottom: 1.5rem; }
.page-title span { color: #00d4ff; }
.btn-add { display: inline-block; margin-bottom: 1.5rem; padding: 8px 20px; border: 1px solid #00d4ff; color: #00d4ff; text-decoration: none; font-size: 12px; letter-spacing: 2px; border-radius: 4px; background: transparent; }
.btn-add:hover { background: #0a2030; }
table { width: 100%; border-collapse: collapse; background: #0d1c30; border-radius: 8px; overflow: hidden; }
thead tr { border-bottom: 1px solid #1e3a5f; }
th { padding: 12px 16px; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #456a8a; font-family: 'Share Tech Mono', monospace; text-align: left; }
td { padding: 12px 16px; font-size: 14px; border-bottom: 1px solid #0f1f35; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #0f2040; }
.client-name { color: #c8e8ff; font-weight: 600; letter-spacing: 1px; }
.client-email { font-family: 'Share Tech Mono', monospace; font-size: 12px; color: #456a8a; }
.client-tel { font-family: 'Share Tech Mono', monospace; font-size: 12px; color: #567; }
.btn-missions { padding: 4px 12px; border: 1px solid #1e5a8f; color: #7af; background: transparent; border-radius: 4px; font-size: 11px; letter-spacing: 1px; text-decoration: none; font-family: 'Rajdhani', sans-serif; }
.btn-missions:hover { background: #0a2040; }
.btn-del { padding: 4px 12px; border: 1px solid #5a1e1e; color: #f77; background: transparent; border-radius: 4px; font-size: 11px; letter-spacing: 1px; text-decoration: none; font-family: 'Rajdhani', sans-serif; }
.btn-del:hover { background: #2a0a0a; }
.initials { width: 36px; height: 36px; border-radius: 50%; background: #0a2a4a; border: 1px solid #1e5a8f; display: flex; align-items: center; justify-content: center; font-family: 'Share Tech Mono', monospace; font-size: 12px; color: #00d4ff; }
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
    <div class="page-title">// REGISTRE DES CLIENTS — <span><?= count($clients) ?> ENREGISTRÉS</span></div>
    <a href="ajouter_client.php" class="btn-add">+ ENREGISTRER UN CLIENT</a>

    <table>
        <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client) : 
                $initiales = strtoupper(substr($client['prenom'], 0, 1) . substr($client['nom'], 0, 1));
            ?>
            <tr>
                <td><div class="initials"><?= $initiales ?></div></td>
                <td style="font-family:'Share Tech Mono',monospace; color:#456;">#<?= str_pad($client['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td class="client-name"><?= htmlspecialchars($client['prenom']) ?> <?= htmlspecialchars($client['nom']) ?></td>
                <td class="client-email"><?= htmlspecialchars($client['email']) ?></td>
                <td class="client-tel"><?= htmlspecialchars($client['telephone']) ?></td>
              <td style="display:flex; gap:8px;">
    <a href="reservations.php?id_client=<?= $client['id'] ?>" class="btn-missions">MISSIONS</a>
    <a href="modifier_client.php?id=<?= $client['id'] ?>" class="btn-mod">MODIFIER</a>
    <a href="supprimer_client.php?id=<?= $client['id'] ?>" class="btn-del" onclick="return confirm('Supprimer ce client ?')">SUPPRIMER</a>
</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<footer>SYS.VER 2.4.1 // PROFONDEUR MAX: -300M // CONNEXION SÉCURISÉE</footer>

</body>
</html>