<?php
require_once "session.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestion des projets</title>
</head>
<body>

<h1>Bienvenue <?php echo $_SESSION['developpeur']['nom']; ?></h1>

<ul>
    <li><a href="developpeurs/liste_developpeurs.php">Gestion des développeurs</a></li>
    <li><a href="projets/liste_projets.php">Gestion des projets</a></li>
    <li><a href="technologies/liste_technologie.php">Gestion des technologies</a></li>
    <li><a href="affectations/liste_affectations.php">Gestion des affectations</a></li>
    <li><a href="auth/logout.php">Déconnexion</a></li>
</ul>

</body>
</html>