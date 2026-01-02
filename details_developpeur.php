<?php
require_once "../config/database.php";
require_once "../session.php";

$db = (new Database())->getConnection();
$id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM developpeurs WHERE id=?");
$stmt->execute([$id]);
$dev = $stmt->fetch();

$stmt = $db->prepare("
SELECT p.titre, p.statut, a.role, a.date_affectation
FROM affections a
JOIN projets p ON a.projet_id = p.id
WHERE a.developpeur_id = ?
");
$stmt->execute([$id]);
$projets = $stmt->fetchAll();
?>

<h2>Détails développeur</h2>

<p><strong>Nom:</strong> <?= $dev['nom'] ?></p>
<p><strong>Email:</strong> <?= $dev['email'] ?></p>
<p><strong>Spécialité:</strong> <?= $dev['specialite'] ?></p>

<?php if ($dev['image']): ?>
<img src="../uploads/<?= $dev['image'] ?>" width="120">
<?php endif; ?>

<h3>Projets affectés</h3>

<table border="1">
<tr>
    <th>Titre</th>
    <th>Statut</th>
    <th>Rôle</th>
    <th>Date</th>
</tr>

<?php foreach ($projets as $p): ?>
<tr>
    <td><?= $p['titre'] ?></td>
    <td><?= $p['statut'] ?></td>
    <td><?= $p['role'] ?></td>
    <td><?= $p['date_affectation'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<br>
<a href="liste_developpeurs.php">Retour</a>
