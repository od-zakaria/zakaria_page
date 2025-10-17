<?php
session_start();

// Si le bouton "logout" est cliqué
if (isset($_POST['logout'])) {
    // Détruire toutes les variables de session
    session_unset();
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
    <link rel="stylesheet" href="styleHome.css">
    <title>home</title>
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
            <button type="submit" name="logout">log out</button>
        </form>    
    </nav>
    <main>
    <div class="container">
        <img src="WhatsApp Image 2025-10-15 at 14.49.41_10b79827.jpg" alt="">
    </div>  
    <div class="paragraph">
        <p>Hello, I'm Zakaria, a Web Develope ,I'm study cyber secutity in faculte des sciences in rabat . </p>
        <p> for my projet, I have namy projet if you can see my projet just click  : <a href="projects.php">See My Work</a> </p>
    
    </div> 
        
    </main>
    <footer>

    </footer>
</body>
</html>