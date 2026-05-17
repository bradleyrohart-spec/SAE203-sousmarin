<?php
require 'connexion.php';

// Filtrage par client si on vient de clients.php
$where = "";
$params = [];
$client_filtre = null;

if (isset($_GET['id_client']) && $_GET['id_client'] !== '') {
    $where = "WHERE r.id_client = ?";
    $params[] = $_GET['id_client'];

    $req = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $req->execute([$_GET['id_client']]);
    $client_filtre = $req->fetch();
}

$req = $pdo->prepare("
    SELECT r.*, 
           c.nom, c.prenom, 
           s.nom AS nom_sousmarin, s.prix_place
    FROM reservations r
    JOIN clients c ON r.id_client = c.id
    JOIN sous_marins s ON r.id_sous_marin = s.id
    $where
    ORDER BY r.date_excursion DESC
");
$req->execute($params);
$reservations = $req->fetchAll();

// Listes pour le formulaire d'ajout
$clients = $pdo->query("SELECT * FROM clients")->fetchAll();
$sous_marins = $pdo->query("SELECT * FROM sous_marins")->fetchAll();

// Ajout d'une réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_client = $_POST['id_client'];
    $id_sous_marin = $_POST['id_sous_marin'];
    $date_excursion = $_POST['date_excursion'];
    $nb_places = $_POST['nb_places'];

    // Calcul du montant automatique
    $req = $pdo->prepare("SELECT prix_place FROM sous_marins WHERE id = ?");
    $req->execute([$id_sous_marin]);
    $sm = $req->fetch();
    $montant = $sm['prix_place'] * $nb_places;

    $req = $pdo->prepare("INSERT INTO reservations (id_client, id_sous_marin, date_excursion, nb_places, montant) VALUES (?, ?, ?, ?, ?)");
    $req->execute([$id_client, $id_sous_marin, $date_excursion, $nb_places, $montant]);
    header('Location: reservations.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Deep Dive - Missions</title>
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
.layout { display: grid; grid-template-columns: 1fr 340px; gap: 2rem; }
.form-card { background: #0d1c30; border: 1px solid #1e3a5f; border-radius: 8px; padding: 1.5rem; height: fit-content; }
.form-title { font-size: 11px; letter-spacing: 2px; color: #456a8a; font-family: 'Share Tech Mono', monospace; margin-bottom: 1.2rem; }
.form-group { margin-bottom: 1rem; }
label { display: block; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #456a8a; margin-bottom: 6px; font-family: 'Share Tech Mono', monospace; }
input, select { width: 100%; background: #070e1a; border: 1px solid #1e3a5f; color: #a8d4f5; padding: 8px 12px; border-radius: 4px; font-family: 'Share Tech Mono', monospace; font-size: 12px; outline: none; }
input:focus, select:focus { border-color: #00d4ff; }
select option { background: #0d1c30; }
.btn-submit { width: 100%; padding: 10px; background: transparent; border: 1px solid #00d4ff; color: #00d4ff; font-family: 'Rajdhani', sans-serif; font-size: 13px; letter-spacing: 2px; border-radius: 4px; cursor: pointer; margin-top: 8px; }
.btn-submit:hover { background: #0a2030; }
table { width: 100%; border-collapse: collapse; background: #0d1c30; border-radius: 8px; overflow: hidden; }
thead tr { border-bottom: 1px solid #1e3a5f; }
th { padding: 12px 16px; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #456a8a; font-family: 'Share Tech Mono', monospace; text-align: left; }
td { padding: 12px 16px; font-size: 14px; border-bottom: 1px solid #0f1f35; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #0f2040; }
.mission-id { font-family: 'Share Tech Mono', monospace; font-size: 12px; color: #456; }
.mission-date { font-family: 'Share Tech Mono', monospace; font-size: 13px; color: #7af; }
.mission-client { color: #c8e8ff; font-weight: 600; }
.mission-sub { color: #456a8a; font-size: 13px; }
.mission-montant { font-family: 'Share Tech Mono', monospace; color: #4d9; font-size: 15px; }
.btn-del { padding: 4px 12px; border: 1px solid #5a1e1e; color: #f77; background: transparent; border-radius: 4px; font-size: 11px; letter-spacing: 1px; text-decoration: none; font-family: 'Rajdhani', sans-serif; }
.btn-del:hover { background: #2a0a0a; }
.filtre-info { background: #0a2030; border: 1px solid #1e5a8f; border-radius: 6px; padding: 10px 16px; margin-bottom: 1.5rem; font-size: 13px; display: flex; align-items: center; justify-content: space-between; }
.filtre-info a { color: #f77; font-size: 11px; letter-spacing: 1px; text-decoration: none; }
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
    <a href="reservations.php" class="active">MISSIONS</a>
    <a href="dashboard.php">TABLEAU DE BORD</a>
</nav>

<main>
    <div class="page-title">// JOURNAL DES MISSIONS — <span><?= count($reservations) ?> ENREGISTRÉES</span></div>

    <?php if ($client_filtre) : ?>
    <div class="filtre-info">
        <span>Filtrage : missions de <strong><?= htmlspecialchars($client_filtre['prenom'] . ' ' . $client_filtre['nom']) ?></strong></span>
        <a href="reservations.php">✕ VOIR TOUTES LES MISSIONS</a>
    </div>
    <?php endif; ?>

    <div class="layout">
        <div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Sous-marin</th>
                        <th>Places</th>
                        <th>Montant</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r) : ?>
                    <tr>
                        <td class="mission-id">#<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="mission-date"><?= date('d/m/Y', strtotime($r['date_excursion'])) ?></td>
                        <td class="mission-client"><?= htmlspecialchars($r['prenom'] . ' ' . $r['nom']) ?></td>
                        <td class="mission-sub"><?= htmlspecialchars($r['nom_sousmarin']) ?></td>
                        <td style="font-family:'Share Tech Mono',monospace;"><?= $r['nb_places'] ?></td>
                        <td class="mission-montant"><?= number_format($r['montant'], 2) ?>€</td>
                        <td><a href="supprimer_reservation.php?id=<?= $r['id'] ?>" class="btn-del" onclick="return confirm('Supprimer cette mission ?')">SUPPRIMER</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="form-card">
            <div class="form-title">// NOUVELLE MISSION</div>
            <form method="POST">
                <div class="form-group">
                    <label>Client</label>
                    <select name="id_client" required>
                        <option value="">-- sélectionner --</option>
                        <?php foreach ($clients as $c) : ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Sous-marin</label>
                    <select name="id_sous_marin" required>
                        <option value="">-- sélectionner --</option>
                        <?php foreach ($sous_marins as $sm) : ?>
                        <option value="<?= $sm['id'] ?>"><?= htmlspecialchars($sm['nom']) ?> — <?= $sm['prix_place'] ?>€/place</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date d'excursion</label>
                    <input type="date" name="date_excursion" required>
                </div>
                <div class="form-group">
                    <label>Nombre de places</label>
                    <input type="number" name="nb_places" min="1" required placeholder="ex: 2">
                </div>
                <button type="submit" class="btn-submit">+ ENREGISTRER LA MISSION</button>
            </form>
        </div>
    </div>
</main>

<footer>SYS.VER 2.4.1 // PROFONDEUR MAX: -300M // CONNEXION SÉCURISÉE</footer>

</body>
</html>