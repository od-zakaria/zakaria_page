<?php
// Activer les erreurs pour debug (retirez en production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

$message = '';
$erreurs = [];

if ($_POST) {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation PHP des champs
    if (empty($nom)) {
        $erreurs[] = 'Le nom est obligatoire.';
    } elseif (strlen($nom) < 2) {
        $erreurs[] = 'Le nom doit faire au moins 2 caractères.';
    }

    if (empty($email)) {
        $erreurs[] = 'L\'email est obligatoire.';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Format d\'email invalide.';
        } else {
            // Vérifier si l'email existe déjà en base
            $checkStmt = $pdo->prepare("SELECT id FROM site_utilisateurs WHERE email = ?");
            if ($checkStmt) {
                $checkStmt->execute([$email]);
                if ($checkStmt->rowCount() > 0) {
                    $erreurs[] = 'Cet email est déjà utilisé.';
                }
            } else {
                $erreurs[] = 'Erreur de préparation de la requête de vérification.';
            }
        }
    }

    if ($age > 0 && ($age < 18 || $age > 120)) {
        $erreurs[] = 'L\'âge doit être entre 18 et 120 ans.';
    }

    if (empty($password)) {
        $erreurs[] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($password) < 8) {
        $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    } elseif ($password !== $confirm_password) {
        $erreurs[] = 'Les mots de passe ne correspondent pas.';
    }

    // Si pas d'erreurs, insérer en base avec le mot de passe haché
    if (empty($erreurs)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);  // Hasher le mot de passe
        try {
            $stmt = $pdo->prepare("INSERT INTO site_utilisateurs (nom, email, age, password) VALUES (?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Erreur de préparation de la requête d'insertion.");
            }
            
            if ($stmt->execute([$nom, $email, $age, $hashed_password])) {
                $message = "Utilisateur ajouté avec succès !";
                header("location:index.php");
            } else {
                $errorInfo = $stmt->errorInfo();
                $erreurs[] = "Erreur lors de l'ajout : " . ($errorInfo[2] ?? "Problème inconnu.");
            }
        } catch (PDOException $e) {
            error_log("PDO Error: " . $e->getMessage());
            $erreurs[] = "Erreur de base de données : Vérifiez la table et le serveur MySQL.";
        } catch (Exception $e) {
            error_log("General Error: " . $e->getMessage());
            $erreurs[] = "Erreur interne : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Mon Site</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Regisetre</h1>
        
        <?php if (!empty($erreurs)): ?>
            <div class="erreurs">
                <h3>Erreurs détectées :</h3>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?php echo htmlspecialchars($erreur); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        
        <form id="formInscription" method="POST" action="">
            <label for="nom">Name :</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom ?? ''); ?>" required>
            
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            
            <label for="password">password :</label>
            <input type="password" id="password" name="password" required>
            
            <label for="confirm_password">Confirme rpassword :</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            
            <label for="age">Âge :</label>
            <input type="number" id="age" name="age" value="<?php echo $age ?? ''; ?>" min="18" max="120">
            
            <button type="submit" >S'inscrire</button>
        </form>
        
        <a href="liste.php">Voir la liste des utilisateurs</a>
    </div>

    <script src="script.js"></script>
</body>
</html>