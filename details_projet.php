<?php
    require_once "../config/database.php";
    require_once "../session.php";
    $db = (new Database())->getConnection();
    $id = $_GET['id'];

    $stmt = $db->prepare("SELECT * FROM projets WHERE id=?");
    $stmt->execute([$id]);
    $projet = $stmt->fetch();

    $stmt = $db->prepare("
    SELECT d.nom, a.role, a.date_affectation
    FROM affections a
    JOIN developpeurs d ON a.developpeur_id = d.id
    WHERE a.projet_id=?
    ");
    $stmt->execute([$id]);
    $devs = $stmt->fetchAll();
    ?>

    <h2>Détails projet</h2>
    <p><b>Titre:</b> <?= $projet['titre'] ?></p>
    <p><b>Type:</b> <?= $projet['type_projet'] ?></p>
    <p><b>Statut:</b> <?= $projet['statut'] ?></p>
    <p><b>Description:</b> <?= $projet['description'] ?></p>

    <h3>Développeurs affectés</h3>
    <table border="1">
        <tr><th>Nom</th><th>Rôle</th><th>Date</th></tr>
        <?php foreach($devs as $d): ?>
        <tr>
        <td><?= $d['nom'] ?></td>
        <td><?= $d['role'] ?></td>
        <td><?= $d['date_affectation'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br><a href="liste_projets.php">⬅ Retour</a>
