<?php
    require_once "../config/database.php";
    require_once "../session.php";

    $db = (new Database())->getConnection();
    $id = $_GET['id'];

    $stmt = $db->prepare("SELECT * FROM technologies WHERE id=?");
    $stmt->execute([$id]);
    $tech = $stmt->fetch();

    $stmt = $db->prepare("
    SELECT p.titre, p.statut
    FROM projet_technologie pt
    JOIN projets p ON pt.projet_id = p.id
    WHERE pt.technologie_id = ?
    ");
    $stmt->execute([$id]);
    $projets = $stmt->fetchAll();
    ?>

    <h2>Détails technologie</h2>

    <p><strong>Nom:</strong> <?= $tech['nom'] ?></p>
    <p><strong>Description:</strong> <?= $tech['description'] ?></p>

    <h3>Projets utilisant cette technologie</h3>

    <table border="1">
    <tr>
            <th>Titre</th>
            <th>Statut</th>
        </tr>

        <?php foreach ($projets as $p): ?>
        <tr>
            <td><?= $p['titre'] ?></td>
            <td><?= $p['statut'] ?></td>
        </tr>
        <?php endforeach; ?>
        </table>

        <br>
        <a href="liste_technologie.php"> Retour</a>
