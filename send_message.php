<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nom']) && isset($_POST['email']) && isset($_POST['message'])) {
        $nom = htmlspecialchars(trim($_POST['nom']));
        $email = htmlspecialchars(trim($_POST['email']));
        $message = htmlspecialchars(trim($_POST['message']));
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Adresse e-mail invalide ❌";
            exit;
        }
        
        $to = "zakariaoumhand@gmail.com";
        $subject = "Nouveau message de ton site";
        $body = "Nom: $nom\nEmail: $email\n\nMessage:\n$message";
        
        $headers = "From: no-reply@votredomaine.com" . "\r\n" .
                   "Reply-To: " . $email . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();
        
        if (mail($to, $subject, $body, $headers)) {
            echo "Message envoyé avec succès ✅";
        } else {
            echo "Erreur lors de l’envoi ❌";
        }
    } else {
        echo "Tous les champs sont requis ❌";
    }
} else {
    echo "Méthode de requête invalide.";
}
?>