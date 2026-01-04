<?php 
session_start(); 

// --- SÉCURITÉ STRICTE : ACCÈS REFUSÉ PAR DÉFAUT ---
$current_page = basename($_SERVER['PHP_SELF']);

// Seules ces pages sont accessibles aux visiteurs non connectés
// On a retiré 'index.php' et 'results.php' de cette liste
$public_pages = ['connexion.php', 'inscription.php']; 

// Si l'utilisateur N'EST PAS connecté ET qu'il n'est pas sur une page publique...
if (!isset($_SESSION['lecteur_id']) && !in_array($current_page, $public_pages)) {
    // ... On le redirige immédiatement vers la connexion
    header("Location: connexion.php");
    exit; // On arrête tout, impossible d'aller plus loin
}

if (!isset($page_title)) {
    $page_title = "Book Sanctuary";
}

$lecteur_prenom = isset($_SESSION['lecteur_prenom']) ? htmlspecialchars($_SESSION['lecteur_prenom']) : 'Lecteur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | Book Sanctuary</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
    <div class="header-content">
        <a href="index.php" class="logo-container">
            <img src="images/logo.png" alt="Logo Book Sanctuary" class="site-logo">
        </a>
        
        <div class="header-text">
            <h1>Bibliothèque Book Sanctuary</h1>
            <p>Le savoir est un refuge</p>
        </div>
    </div>
    
    <nav class="main-nav">        
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="results.php">Catalogue</a></li>
                <li><a href="wishlist.php">Ma Liste</a></li>
                <li><a href="historique.php">Historique</a></li> 
                
                <?php if (isset($_SESSION['lecteur_id'])): ?>
                    <li><a href="admin_panel.php">Admin</a></li>
                    <li class="user-status">Bonjour, <?php echo $lecteur_prenom; ?></li>
                    <li><a href="deconnexion.php" style="color: var(--error);">Déconnexion</a></li> 
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>