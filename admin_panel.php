<?php 
$page_title = "Administration";
require 'config.php';
require 'header.php'; 
?>

<section class="wishlist-page">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid var(--glass-border); padding-bottom: 20px;">
        <div>
            <h2 style="margin: 0;">Gestion du Catalogue</h2>
            <p style="color: var(--text-muted); margin: 5px 0 0 0; font-size: 0.9rem;">Gérez les ouvrages disponibles dans la bibliothèque.</p>
        </div>
        <a href="create_book.php" class="btn-primary" style="display: flex; align-items: center; gap: 8px;">
            <span>➕</span> Ajouter un livre
        </a>
    </div>

    <?php
    // --- GESTION DES NOTIFICATIONS ---
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'deleted') {
            echo "<div class='message success'>✅ Le livre a été supprimé avec succès.</div>";
        }
        if ($_GET['status'] == 'error_delete') {
            echo "<div class='message error'>⚠️ Impossible de supprimer ce livre. Il est probablement lié à des emprunts en cours ou passés.</div>";
        }
        if ($_GET['status'] == 'updated') { // Ajout pour le retour d'update
            echo "<div class='message success'>💾 Les modifications ont été enregistrées.</div>";
        }
    }
    ?>

    <?php
    // --- LISTE DES LIVRES ---
    // J'ai ajouté 'couverture' à la requête pour afficher une miniature si possible (touche Premium)
    $stmt = $conn->prepare("SELECT id, titre, auteur, couverture FROM Livres ORDER BY id DESC");
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "<ul class='wishlist-ul'>";
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<li class='wishlist-item'>";
            
            // Miniature (Optionnel : si vous avez des images, c'est beaucoup plus joli)
            $cover = !empty($row['couverture']) ? htmlspecialchars($row['couverture']) : null;
            if ($cover) {
                echo "<img src='images/$cover' alt='Cover' class='result-cover-thumb' style='width: 50px; height: 75px; object-fit: cover; border-radius: 4px; margin-right: 20px;'>";
            } else {
                // Placeholder si pas d'image
                echo "<div style='width: 50px; height: 75px; background: rgba(255,255,255,0.1); border-radius: 4px; margin-right: 20px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;'>📖</div>";
            }

            // Informations du livre
            echo "<div class='item-info'>";
            echo "<strong style='font-size: 1.1rem; display: block;'>" . htmlspecialchars($row['titre']) . "</strong>";
            echo "<span style='color: var(--text-muted); font-size: 0.9rem;'>de " . htmlspecialchars($row['auteur']) . "</span>";
            echo "</div>";

            // Boutons d'action
            echo "<div class='actions' style='display: flex; gap: 10px;'>";
            echo "<a href='update_book.php?id=" . $row['id'] . "' class='btn-details' title='Modifier'>✏️ Modifier</a>";
            
            // Le onclick confirm est crucial pour éviter les accidents
            echo "<a href='delete_book.php?id=" . $row['id'] . "' class='btn-remove' onclick=\"return confirm('⚠️ Êtes-vous sûr de vouloir supprimer définitivement « " . addslashes($row['titre']) . " » ?');\" title='Supprimer'>🗑️</a>";
            echo "</div>";
            
            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "<div style='text-align: center; padding: 40px; color: var(--text-muted);'>";
        echo "<p style='font-size: 1.2rem;'>Le catalogue est vide.</p>";
        echo "<a href='create_book.php' style='color: var(--primary); font-weight: bold;'>Commencez par ajouter un livre</a>";
        echo "</div>";
    }
    $conn = null;
    ?>

</section>

<?php require 'footer.php'; ?>