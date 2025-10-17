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
    <link rel="stylesheet" href="stylepojet.css">
    <title>projet</title>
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
        <h2>For my worki will show a little projet </h2>
            <ol type="1">
                <li>Tennis Tournament in C</li>
                <li>Phone Directory in C</li>
                <li>also Phone Directory in C++</li>
                <li>Creat tringl in C</li>
                <li>Simpl calculator in C++</li>
                <li>Creat tic-tac-teo (X-O) in HTML ,and CSS JS</li>
                <li>calcuator in HTML , CSS and JS</li>
                <li>Login Form in PHP</li>
                <li>this page web in PHP</li>
            </ol>
        <div class="link">    
            <p>View on GitHub <a href="https://github.com/od-zakaria">https://github.com/od-zakaria</a></p>
        </div>
        
    </div>
        
    </main>
    <footer>

    </footer>
</body>
</html>