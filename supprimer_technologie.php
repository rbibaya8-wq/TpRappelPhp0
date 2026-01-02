<?php
    require_once "../config/database.php";
    require_once "../session.php";

    $db = (new Database())->getConnection();
    $id = $_GET['id'];

    if (isset($_POST['confirm'])) {
        $stmt = $db->prepare("DELETE FROM technologies WHERE id=?");
        $stmt->execute([$id]);
        header("Location: liste_technologie.php");
    }
    ?>

    <h3>Es-tu sûre de vouloir supprimer ce technologie</h3>

    <form method="POST">
        <button name="confirm">oui</button>
        <a href="liste_technologie.php">non</a>
    </form>
