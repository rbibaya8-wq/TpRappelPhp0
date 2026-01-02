<?php
    require_once "../config/database.php";
    require_once "../session.php";

    $db = (new Database())->getConnection();

    $sql = "
    SELECT t.id, t.nom,
    COUNT(pt.projet_id) AS nb_projets
    FROM technologies t
    LEFT JOIN projet_technologie pt ON t.id = pt.technologie_id
    GROUP BY t.id
    ";

    $technos = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Liste des technologies</h2>

    <a href="ajout_technologie.php">➕ Ajouter technologie</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>Nom</th>
            <th>Nb projets</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($technos as $t): ?>
        <tr>
            <td><?= $t['nom'] ?></td>
            <td><?= $t['nb_projets'] ?></td>
            <td>
                <a href="details_technologie.php?id=<?= $t['id'] ?>">Détails</a> |
                <a href="modifier_technologie.php?id=<?= $t['id'] ?>">Modifier</a> |
                <a href="supprimer_technologie.php?id=<?= $t['id'] ?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </table>
