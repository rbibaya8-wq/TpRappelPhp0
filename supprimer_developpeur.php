<?php
require_once "../config/database.php";
require_once "../session.php";

$db = (new Database())->getConnection();
$id = $_GET['id'];

if (isset($_POST['confirm'])) {
    $stmt = $db->prepare("DELETE FROM developpeurs WHERE id=?");
    $stmt->execute([$id]);
    header("Location: liste_developpeurs.php");
}
?>

<h3>Es-tu sûre de vouloir supprimer ce développeur</h3>

<form method="POST">
    <button name="confirm">oui</button>
    <a href="liste_developpeurs.php">non</a>
</form>
