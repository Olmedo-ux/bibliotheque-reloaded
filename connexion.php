<?php
session_start();
$page_title = "Connexion";
require 'config.php';
$message = '';

if (isset($_SESSION['lecteur_id'])) { header("Location: index.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... (LOGIQUE PHP EXACTEMENT LA MÊME QUE L'ORIGINAL) ...
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $sql = "SELECT id, nom, prenom, mot_de_passe FROM Lecteurs WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['lecteur_id'] = $user['id'];
            $_SESSION['lecteur_nom'] = $user['nom'];
            $_SESSION['lecteur_prenom'] = $user['prenom'];
            header("Location: index.php"); exit;
        } else { $message = "<p class='message error'>Email ou mot de passe incorrect.</p>"; }
    } else { $message = "<p class='message error'>Email ou mot de passe incorrect.</p>"; }
}
$conn = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Book Sanctuary</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-register-page" style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
        <section class="admin-form">
            <h2 style="text-align: center;">Bienvenue</h2>
            <?php echo $message; ?>
            <form action="connexion.php" method="POST">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" required placeholder="exemple@email.com">
                
                <label for="password">Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••">
                
                <button type="submit" class="btn-primary" style="width: 100%;">Se connecter</button>
            </form>
            <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">
                Nouveau ici ? <a href="inscription.php" style="color: var(--primary);">Créer un compte</a>
            </p>
        </section>
    </div>
</body>
</html>