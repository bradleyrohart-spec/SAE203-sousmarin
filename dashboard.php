<?php
require 'connexion.php';

// Chiffre d'affaire du mois en cours
$req = $pdo->query("
    SELECT SUM(montant) AS ca_mois 
    FROM reservations 
    WHERE MONTH(date_excursion) = MONTH(CURDATE()) 
    AND YEAR(date_excursion) = YEAR(CURDATE())
");
$ca_mois = $req->fetch()['ca_mois'] ?? 0;

// Nombre de réservations aujourd'hui
$req = $pdo->query("
    SELECT COUNT(*) AS resa_jour 
    FROM reservations 
    WHERE date_excursion = CURDATE()
");
$resa_jour = $req->fetch()['resa_jour'];

// Nombre total de clients
$req = $pdo->query("SELECT COUNT(*) AS total FROM clients");
$total_clients = $req->fetch()['total'];

// Nombre total de réservations
$req = $pdo->query("SELECT COUNT(*) AS total FROM reservations");
$total_resa = $req->fetch()['total'];

// Sous-marin le plus rentable
$req = $pdo->query("
    SELECT s.nom, SUM(r.montant) AS total_ca
    FROM reservations r
    JOIN sous_marins s ON r.id_sous_marin = s.id
    GROUP BY s.id, s.nom
    ORDER BY total_ca DESC
    LIMIT 1
");
$top_sm = $req->fetch();

// Sous-marin le plus réservé
$req = $pdo->query("
    SELECT s.nom, COUNT(r.id) AS nb_resa
    FROM reservations r
    JOIN sous_marins s ON r.id_sous_marin = s.id
    GROUP BY s.id, s.nom
    ORDER BY nb_resa DESC
    LIMIT 1
");
$top_resa = $req->fetch();

// Taux d'occupation ce mois (places réservées / places totales disponibles)
$req = $pdo->query("
    SELECT SUM(r.nb_places) AS places_reservees
    FROM reservations r
    WHERE MONTH(date_excursion) = MONTH(CURDATE())
    AND YEAR(date_excursion) = YEAR(CURDATE())
");
$places_reservees = $req->fetch()['places_reservees'] ?? 0;

$req = $pdo->query("SELECT SUM(capacite) AS capacite_totale FROM sous_marins");
$capacite_totale = $req->fetch()['capacite_totale'];

$taux = $capacite_totale > 0 ? round(($places_reservees / $capacite_totale) * 100) : 0;

// 5 dernières réservations
$req = $pdo->query("
    SELECT r.*, c.nom, c.prenom, s.nom AS nom_sousmarin
    FROM reservations r
    JOIN clients c ON r.id_client = c.id
    JOIN sous_marins s ON r.id_sous_marin = s.id
    ORDER BY r.id DESC
    LIMIT 5
");
$dernieres = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Deep Dive - Tableau de bord</title>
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
.kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 2rem; }
.kpi { background: #0d1c30; border: 1px solid #1e3a5f; border-radius: 8px; padding: 1.25rem; }
.kpi-label { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: #456; font-family: 'Share Tech Mono', monospace; margin-bottom: 8px; }
.kpi-value { font-family: 'Share Tech Mono', monospace; font-size: 28px; color: #00d4ff; }
.kpi-value.orange { color: #ff6b35; }
.kpi-value.green { color: #4d9; }
.kpi-sub { font-size: 11px; color: #456; margin-top: 4px; }
.section-title { font-size: 11px; letter-spacing: 3px; color: #456; text-transform: uppercase; font-family: 'Share Tech Mono', monospace; margin-bottom: 1rem; }
.bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 2rem; }
.info-card { background: #0d1c30; border: 1px solid #1e3a5f; border-radius: 8px; padding: 1.25rem; }
.info-card-title { font-size: 10px; letter-spacing: 2px; color: #456a8a; font-family: 'Share Tech Mono', monospace; margin-bottom: 12px; }
.info-name { font-size: 20px; font-weight: 600; color: #c8e8ff; letter-spacing: 1px; }
.info-stat { font-family: 'Share Tech Mono', monospace; font-size: 14px; color: #4d9; margin-top: 4px; }
.taux-bar { height: 6px; background: #1e3a5f; border-radius: 3px; margin-top: 12px; }
.taux-fill { height: 100%; border-radius: 3px; background: #00d4ff; transition: width 1s; }
table { width: 100%; border-collapse: collapse; background: #0d1c30; border-radius: 8px; overflow: hidden; }
thead tr { border-bottom: 1px solid #1e3a5f; }
th { padding: 10px 16px; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #456a8a; font-family: 'Share Tech Mono', monospace; text-align: left; }
td { padding: 10px 16px; font-size: 13px; border-bottom: 1px solid #0f1f35; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #0f2040; }
.montant { font-family: 'Share Tech Mono', monospace; color: #4d9; }
.date { font-family: 'Share Tech Mono', monospace; color: #7af; font-size: 12px; }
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
    <a href="clients.php">CLIENTS</a>
    <a href="reservations.php">MISSIONS</a>
    <a href="dashboard.php" class="active">TABLEAU DE BORD</a>
</nav>

<main>
    <div class="page-title">// TABLEAU DE BORD — <span>DONNÉES EN TEMPS RÉEL</span></div>

    <div class="kpi-grid">
        <div class="kpi">
            <div class="kpi-label">Chiffre d'affaires du mois</div>
            <div class="kpi-value green"><?= number_format($ca_mois, 2) ?>€</div>
            <div class="kpi-sub">mois en cours</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Missions aujourd'hui</div>
            <div class="kpi-value orange"><?= $resa_jour ?></div>
            <div class="kpi-sub">excursions du jour</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Total clients</div>
            <div class="kpi-value"><?= $total_clients ?></div>
            <div class="kpi-sub">inscrits</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Total missions</div>
            <div class="kpi-value"><?= $total_resa ?></div>
            <div class="kpi-sub">toutes dates</div>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="info-card">
            <div class="info-card-title">// SOUS-MARIN LE PLUS RENTABLE</div>
            <div class="info-name"><?= $top_sm ? htmlspecialchars($top_sm['nom']) : 'N/A' ?></div>
            <div class="info-stat"><?= $top_sm ? number_format($top_sm['total_ca'], 2) . '€ générés' : '' ?></div>
        </div>
        <div class="info-card">
            <div class="info-card-title">// SOUS-MARIN LE PLUS RÉSERVÉ</div>
            <div class="info-name"><?= $top_resa ? htmlspecialchars($top_resa['nom']) : 'N/A' ?></div>
            <div class="info-stat"><?= $top_resa ? $top_resa['nb_resa'] . ' missions' : '' ?></div>
        </div>
    </div>

    <div class="info-card" style="margin-bottom: 2rem;">
        <div class="info-card-title">// TAUX D'OCCUPATION CE MOIS</div>
        <div style="display:flex; align-items:baseline; gap:12px;">
            <div class="kpi-value" style="font-size:22px;"><?= $taux ?>%</div>
            <div class="kpi-sub"><?= $places_reservees ?> places réservées sur <?= $capacite_totale ?> disponibles</div>
        </div>
        <div class="taux-bar"><div class="taux-fill" style="width:<?= $taux ?>%"></div></div>
    </div>

    <div class="section-title">// 5 DERNIÈRES MISSIONS</div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Client</th>
                <th>Sous-marin</th>
                <th>Places</th>
                <th>Montant</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dernieres as $r) : ?>
            <tr>
                <td style="font-family:'Share Tech Mono',monospace; color:#456;">#<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td class="date"><?= date('d/m/Y', strtotime($r['date_excursion'])) ?></td>
                <td style="color:#c8e8ff; font-weight:600;"><?= htmlspecialchars($r['prenom'] . ' ' . $r['nom']) ?></td>
                <td style="color:#456a8a;"><?= htmlspecialchars($r['nom_sousmarin']) ?></td>
                <td style="font-family:'Share Tech Mono',monospace;"><?= $r['nb_places'] ?></td>
                <td class="montant"><?= number_format($r['montant'], 2) ?>€</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<footer>SYS.VER 2.4.1 // PROFONDEUR MAX: -300M // CONNEXION SÉCURISÉE</footer>

</body>
</html>