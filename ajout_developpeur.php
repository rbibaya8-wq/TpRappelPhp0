<?php
require_once "../config/database.php";
require_once "../session.php";

$db = (new Database())->getConnection();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $specialite = $_POST['specialite'];

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = time() . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
    }

    $stmt = $db->prepare("
        INSERT INTO developpeurs (nom, email, mot_de_passe, specialite, image)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$nom, $email, $password, $specialite, $image]);

    header("Location: liste_developpeurs.php");
}
?>

<h2>Ajouter développeur</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nom" placeholder="Nom" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br><br>
    <input type="text" name="specialite" placeholder="Spécialité"><br><br>
    <input type="file" name="image"><br><br>
    <button type="submit">Enregistrer</button>
</form>
