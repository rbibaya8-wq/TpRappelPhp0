<?php
require_once "../config/database.php";
require_once "../session.php";

$db = (new Database())->getConnection();
$id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM developpeurs WHERE id=?");
$stmt->execute([$id]);
$dev = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $db->prepare("
        UPDATE developpeurs 
        SET nom=?, email=?, specialite=? 
        WHERE id=?
    ");
    $stmt->execute([
        $_POST['nom'],
        $_POST['email'],
        $_POST['specialite'],
        $id
    ]);

    header("Location: liste_developpeurs.php");
}
?>

<h2>Modifier développeur</h2>

<form method="POST">
    <input type="text" name="nom" value="<?= $dev['nom'] ?>"><br><br>
    <input type="email" name="email" value="<?= $dev['email'] ?>"><br><br>
    <input type="text" name="specialite" value="<?= $dev['specialite'] ?>"><br><br>
    <button type="submit">Modifier</button>
</form>
