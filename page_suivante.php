<?php
session_start();

// Si l'utilisateur clique sur le bouton "Déconnexion"
if (isset($_POST['logout'])) {
    // Supprimer toutes les variables de session
    $_SESSION = [];

    // Détruire complètement la session
    session_destroy();

    // Rediriger vers la page de connexion
    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>page_suivante</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="projects.php">My projet</a></li>
            <li><a href="contact.php">contact</a></li>

        </ul>
        <form method="post" style="display:inline;">
            <button type="submit" name="logout" >log out</button>
        </form>
    </nav>
    <main>
    <div class="container">
        <h1>Welcom to my page</h1>
        
    </div>
    </main>
    <footer>

    </footer>
</body>
</html>