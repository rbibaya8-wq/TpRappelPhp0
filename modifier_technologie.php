<?php
    require_once "../config/database.php";
    require_once "../session.php";

    $db = (new Database())->getConnection();
    $id = $_GET['id'];

    $stmt = $db->prepare("SELECT * FROM technologies WHERE id=?");
    $stmt->execute([$id]);
    $tech = $stmt->fetch();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $stmt = $db->prepare(
            "UPDATE technologies SET nom=?, description=? WHERE id=?"
        );
        $stmt->execute([
            $_POST['nom'],
            $_POST['description'],
            $id
        ]);

        header("Location: liste_technologie.php");
    }
    ?>

    <h2>Modifier technologie</h2>

    <form method="POST">
        <input type="text" name="nom" value="<?= $tech['nom'] ?>"><br><br>
        <textarea name="description"><?= $tech['description'] ?></textarea><br><br>
        <button type="submit">Modifier</button>
    </form>
