<?php 
$page_title = "Détails du Livre";
require 'config.php';
require 'header.php'; 

$book_in_wishlist = false;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $bookId = $_GET['id'];
    // ... (LOGIQUE PHP INCHANGÉE POUR RÉCUPÉRATION) ...
    $stmt = $conn->prepare("SELECT * FROM Livres WHERE id = ?");
    $stmt->execute([$bookId]);

    if ($stmt->rowCount() > 0) {
        $book = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $check_sql = "SELECT id_livre FROM Liste_lecture WHERE id_livre = ? AND id_lecteur = ? AND date_retour IS NULL";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->execute([$bookId, $_SESSION['lecteur_id']]);
        if ($check_stmt->rowCount() > 0) { $book_in_wishlist = true; }
?>

<section class="book-details-page">
    <?php if (isset($_GET['status']) && $_GET['status'] == 'already_added') echo "<p class='message error'>Ce livre est déjà dans votre liste.</p>"; ?>

    <div class='book-flex-container'>
        <div class='book-cover-container'>
            <?php $img = !empty($book['couverture']) ? $book['couverture'] : 'default.jpg'; ?>
            <img src='images/<?php echo htmlspecialchars($img); ?>' alt='Couverture' class='book-cover-img'>
        </div>

        <div class='book-info-text'>
            <h2><?php echo htmlspecialchars($book['titre']); ?></h2>
            <p style="font-size: 1.2rem;">de <strong><?php echo htmlspecialchars($book['auteur']); ?></strong></p>
            
            <div style="display: flex; gap: 20px; margin: 15px 0; color: var(--text-muted); font-size: 0.9rem;">
                <span>🏢 <?php echo htmlspecialchars($book['maison_edition']); ?></span>
                <span>📚 <?php echo htmlspecialchars($book['nombre_exemplaire']); ?> en stock</span>
            </div>
            
            <div class='description'>
                <h3 style="font-size: 1.1rem; color: var(--primary);">Résumé</h3>
                <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
            </div>

            <?php if (!$book_in_wishlist): ?>
                <form action='add_to_wishlist.php' method='POST'>
                    <input type='hidden' name='book_id' value='<?php echo $book['id']; ?>'>
                    <button type='submit' class="btn-primary" style="width: 100%; max-width: 300px;">
                        ➕ Emprunter ce livre
                    </button>
                </form>
            <?php else: ?>
                <div class='message success' style="display: inline-block;">
                    ✅ Ce livre est actuellement dans votre <a href='wishlist.php' style='text-decoration: underline;'>liste de lecture</a>.
                </div>
            <?php endif; ?>
        </div> 
    </div> 
<?php 
    } else { echo "<p>Livre introuvable.</p>"; }
} else { echo "<p>Aucun livre sélectionné.</p>"; }
$conn = null;
?>
</section>
<?php require 'footer.php'; ?>