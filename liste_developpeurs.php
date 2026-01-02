<?php
    require_once "../config/database.php";
    require_once "../session.php";

    $db = (new Database())->getConnection();

    $nom = $_GET['nom'] ?? "";

    $sql = "
    SELECT d.id, d.nom, d.specialite,
    COUNT(a.projet_id) AS nb_projets
    FROM developpeurs d
    LEFT JOIN affections a ON d.id = a.developpeur_id
    WHERE d.nom LIKE :nom
    GROUP BY d.id
    ";

    $stmt = $db->prepare($sql);
    $stmt->bindValue(":nom", "%$nom%");
    $stmt->execute();
    $developpeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Liste des développeurs</h2>

    <form method="GET">
        <input type="text" name="nom" placeholder="Filtrer par nom">
        <button type="submit">Rechercher</button>
    </form>

    <br>

    <a href="ajout_developpeur.php"> Ajouter developpeur</a>

    <table border="1" cellpadding="5">
    <tr>
        <th>Nom</th>
        <th>Specialite</th>
        <th>Nb projets</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($developpeurs as $d): ?>
    <tr>
        <td><?= $d['nom'] ?></td>
        <td><?= $d['specialite'] ?></td>
        <td><?= $d['nb_projets'] ?></td>
        <td>
            <a href="details_developpeur.php?id=<?= $d['id'] ?>">Details</a> |
            <a href="modifier_developpeur.php?id=<?= $d['id'] ?>">Modifier</a> |
            <a href="supprimer_developpeur.php?id=<?= $d['id'] ?>">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </table>
