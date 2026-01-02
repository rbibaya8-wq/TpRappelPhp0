<?php
    require_once "../config/database.php";
    require_once "../session.php";

    $db = (new Database())->getConnection();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $stmt = $db->prepare(
            "INSERT INTO technologies (nom, description) VALUES (?, ?)"
        );
        $stmt->execute([$_POST['nom'], $_POST['description']]);

        header("Location: liste_technologie.php");
    }
    ?>

    <h2>Ajouter technologie</h2>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom technologie" required><br><br>
        <textarea name="description" placeholder="Description"></textarea><br><br>
        <button type="submit">Enregistrer</button>
    </form>
