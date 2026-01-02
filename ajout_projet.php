<?php
    require_once "../config/database.php";
    require_once "../session.php";
    $db = (new Database())->getConnection();

    $technos = $db->query("SELECT * FROM technologies")->fetchAll();

    if($_SERVER["REQUEST_METHOD"]==="POST"){
    $stmt = $db->prepare("
        INSERT INTO projets (titre,type_projet,date_debut,date_fin,description,statut)
        VALUES (?,?,?,?,?,?)
    ");
    $stmt->execute([
        $_POST['titre'], $_POST['type'], $_POST['date_debut'],
        $_POST['date_fin'], $_POST['description'], $_POST['statut']
    ]);
    $projet_id = $db->lastInsertId();

    if(!empty($_POST['technologies'])){
        $stmt = $db->prepare("INSERT INTO projet_technologie VALUES (?,?)");
        foreach($_POST['technologies'] as $tech){
        $stmt->execute([$projet_id,$tech]);
        }
    }
    header("Location: liste_projets.php");
    }
    ?>

    <h2>Ajouter projet</h2>
    <form method="POST">
    <input name="titre" placeholder="Titre" required><br><br>
    <input name="type" placeholder="Type" required><br><br>
    <input type="date" name="date_debut"><br><br>
    <input type="date" name="date_fin"><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>

    <select name="statut">
    <option>en attente</option>
    <option>en cours</option>
    <option>termine</option>
    </select><br><br>

    <b>Technologies:</b><br>
    <?php foreach($technos as $t): ?>
    <label>
    <input type="checkbox" name="technologies[]" value="<?= $t['id'] ?>"> <?= $t['nom'] ?>
    </label><br>
    <?php endforeach; ?>

    <br><button>Enregistrer</button>
    </form>
