<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si tous les champs requis sont présents
    if (isset($_POST['nom']) && isset($_POST['email']) && isset($_POST['message'])) {
        $nom = htmlspecialchars(trim($_POST['nom']));  // Trim pour enlever les espaces inutiles
        $email = htmlspecialchars(trim($_POST['email']));
        $message = htmlspecialchars(trim($_POST['message']));
        
        // Valider l'e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Adresse e-mail invalide ❌";
            exit;  // Arrêter l'exécution
        }
        
        $to = "zakariaoumhand@gmail.com";  // Adresse de destination
        $subject = "Nouveau message de ton site";
        $body = "Nom: $nom\nEmail: $email\n\nMessage:\n$message";
        
        // Construire les en-têtes de manière sécurisée
        // Utiliser une adresse fixe pour From (par exemple, votre e-mail de domaine) pour éviter les problèmes
        // et mettre Reply-To à l'e-mail de l'utilisateur
        $headers = "From: no-reply@votredomaine.com" . "\r\n" .  // Remplacez par une adresse valide de votre serveur
                   "Reply-To: " . $email . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();
        
        // Envoyer l'e-mail
        if (mail($to, $subject, $body, $headers)) {
            echo "Message envoyé avec succès ✅";
        } else {
            echo "Erreur lors de l’envoi ❌";  // Plus de détails pourraient être ajoutés avec un journal d'erreurs
        }
    } else {
        echo "Tous les champs (nom, email, message) sont requis ❌";
    }
} else {
    echo "Méthode de requête invalide. Utilisez POST.";
}
?>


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
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="style-contact.css">
    <title>contact</title>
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
    
    <section class="contact-section">
    <h1>Contactez-moi</h1>
    <p>Vous pouvez m’envoyer un message directement via ce formulaire 👇</p>

    <form method="POST" action="send_message.php" class="contact-form">
      <label for="name">Nom :</label>
      <input type="text" id="nom" name="nom" placeholder="Votre nom" required>

      <label for="email">Email :</label>
      <input type="email" id="email" name="email" placeholder="Votre adresse email" required>

      <label for="message">Message :</label>
      <textarea id="message" name="message" rows="5" placeholder="Votre message..." required></textarea>

      <button type="submit">Envoyer</button>
    </form>

    <div class="social-links">
      <a href="https://github.com/tonprofil" target="_blank"><i class='bx bxl-github'></i> </a>
      <a href="https://www.linkedin.com/in/tonprofil" target="_blank"><i class='bx bxl-linkedin' ></i></a>
      <a href="mailto:tonemail@example.com"><i class='bx bxl-google' ></i> </a>
    </div>
  </section>
  
</body>
</html>