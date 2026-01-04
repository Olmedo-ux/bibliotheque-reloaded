<?php
$page_title = "Inscription";
require 'config.php';
$message = '';

// --- LOGIQUE MÉTIER INCHANGÉE ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Hachage sécurisé
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO Lecteurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $hashed_password]);
        
        $message = "<div class='message success'>🎉 Inscription réussie ! Bienvenue. <br>Vous pouvez maintenant vous <a href='connexion.php' style='text-decoration: underline; font-weight: bold;'>connecter</a>.</div>";

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Email déjà utilisé
            $message = "<div class='message error'>⚠️ Cet email est déjà associé à un compte.</div>";
        } else {
            $message = "<div class='message error'>Erreur technique : " . $e->getMessage() . "</div>";
        }
    }
}
$conn = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejoindre le Sanctuaire | Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="login-register-page" style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;">
        
        <section class="admin-form" style="width: 100%; max-width: 450px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-size: 2rem; margin-bottom: 10px;">Rejoignez-nous</h2>
                <p style="color: var(--text-muted);">Créez votre carte de lecteur numérique.</p>
            </div>

            <?php echo $message; ?>

            <?php if (strpos($message, 'success') === false): // Masquer le formulaire si inscrit avec succès ?>
            <form action="inscription.php" method="POST">
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" required placeholder="Jean" autocomplete="given-name">
                    </div>
                    <div style="flex: 1;">
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" required placeholder="Dupont" autocomplete="family-name">
                    </div>
                </div>
                
                <label for="email">Adresse Email</label>
                <input type="email" name="email" required placeholder="jean.dupont@exemple.com" autocomplete="email">
                
                <label for="password">Mot de passe</label>
                <input type="password" name="password" required placeholder="Choisissez un mot de passe fort" autocomplete="new-password">
                
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px;">Créer mon compte</button>
            </form>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid var(--glass-border);">
                <p style="color: var(--text-muted); font-size: 0.9rem;">
                    Vous avez déjà un compte ? <br>
                    <a href="connexion.php" style="color: var(--primary); font-weight: bold; font-size: 1rem;">Se connecter</a>
                </p>
                <p style="margin-top: 15px; font-size: 0.8rem;">
                    <a href="index.php" style="color: var(--text-muted);">← Retour à l'accueil</a>
                </p>
            </div>
        </section>

    </div>
</body>
</html>