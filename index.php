<?php
require 'connexion.php';
$req = $pdo->query("SELECT * FROM sous_marins");
$sous_marins = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Deep Dive - Flotte</title>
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
.btn-add { display: inline-block; margin-bottom: 1.5rem; padding: 8px 20px; border: 1px solid #00d4ff; color: #00d4ff; text-decoration: none; font-size: 12px; letter-spacing: 2px; border-radius: 4px; background: transparent; transition: background 0.2s; }
.btn-add:hover { background: #0a2030; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
.card { background: #0d1c30; border: 1px solid #1e3a5f; border-radius: 8px; padding: 1.25rem; }
.card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
.card-name { font-size: 18px; font-weight: 600; color: #c8e8ff; letter-spacing: 2px; }
.badge { font-size: 10px; padding: 3px 10px; border-radius: 3px; letter-spacing: 1px; background: #0a2a1a; color: #4d9; border: 1px solid #1a4a2a; }
.card-desc { font-family: 'Share Tech Mono', monospace; font-size: 12px; color: #456a8a; margin-bottom: 14px; }
.card-stats { display: flex; gap: 20px; margin-bottom: 12px; }
.stat-label { font-size: 10px; color: #456; text-transform: uppercase; letter-spacing: 1px; }
.stat-value { font-family: 'Share Tech Mono', monospace; font-size: 18px; color: #00d4ff; }
.depth-bar { height: 3px; background: #1e3a5f; border-radius: 2px; margin-bottom: 14px; }
.depth-fill { height: 100%; border-radius: 2px; background: #00d4ff; }
.card-actions { display: flex; gap: 8px; }
.btn-mod { padding: 6px 14px; border: 1px solid #1e5a8f; color: #7af; background: transparent; border-radius: 4px; cursor: pointer; font-size: 11px; letter-spacing: 1px; font-family: 'Rajdhani', sans-serif; text-decoration: none; }
.btn-del { padding: 6px 14px; border: 1px solid #5a1e1e; color: #f77; background: transparent; border-radius: 4px; cursor: pointer; font-size: 11px; letter-spacing: 1px; font-family: 'Rajdhani', sans-serif; text-decoration: none; }
.btn-mod:hover { background: #0a2040; }
.btn-del:hover { background: #2a0a0a; }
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
    <a href="index.php" class="active">FLOTTE</a>
    <a href="clients.php">CLIENTS</a>
    <a href="reservations.php">MISSIONS</a>
    <a href="dashboard.php">TABLEAU DE BORD</a>
</nav>

<main>
    <div class="page-title">// GESTION DE LA FLOTTE — <span><?= count($sous_marins) ?> UNITÉS</span></div>
    <a href="ajouter_sousmarin.php" class="btn-add">+ AJOUTER UNE UNITÉ</a>

    <div class="grid">
        <?php foreach ($sous_marins as $sm) : 
            $pct = min(100, ($sm['prix_place'] / 200) * 100);
        ?>
        <div class="card">
            <div class="card-header">
                <div class="card-name"><?= htmlspecialchars($sm['nom']) ?></div>
                <div class="badge">EN SERVICE</div>
            </div>
            <div class="card-desc">// <?= htmlspecialchars($sm['description']) ?></div>
            <div class="card-stats">
                <div>
                    <div class="stat-label">capacité</div>
                    <div class="stat-value"><?= str_pad($sm['capacite'], 2, '0', STR_PAD_LEFT) ?></div>
                </div>
                <div>
                    <div class="stat-label">prix / place</div>
                    <div class="stat-value"><?= $sm['prix_place'] ?>€</div>
                </div>
            </div>
            <div class="depth-bar"><div class="depth-fill" style="width:<?= $pct ?>%"></div></div>
            <div class="card-actions">
                <a href="modifier_sousmarin.php?id=<?= $sm['id'] ?>" class="btn-mod">MODIFIER</a>
                <a href="supprimer_sousmarin.php?id=<?= $sm['id'] ?>" class="btn-del" onclick="return confirm('Supprimer cette unité ?')">SUPPRIMER</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<footer>SYS.VER 2.4.1 // PROFONDEUR MAX: -300M // CONNEXION SÉCURISÉE</footer>

</body>
</html>