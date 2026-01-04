<?php 
$page_title = "Accueil"; 
require 'config.php'; 
require 'header.php'; 
?>

<section class="search">
    <h2 style="color: white; font-size: 2.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">Trouvez votre prochaine évasion</h2>
    <p style="color: #ddd;">Explorez notre collection de classiques et de nouveautés.</p>
    
    <form action="results.php" method="GET">
        <input type="text" name="query" placeholder="Rechercher un titre, un auteur..." required> 
        <button type="submit">Rechercher</button>
    </form>
</section>

<section class="latest-books results-page">
    <div class="section-header" style="border-bottom: 1px solid var(--glass-border); margin-bottom: 30px; padding-bottom: 10px;">
        <h2> Les Nouveautés</h2>
    </div>
    
    <?php
    $sql = "SELECT id, titre, auteur, couverture FROM Livres ORDER BY id DESC LIMIT 6";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "<div class='results-grid'>"; 
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<article class='book-result'>";
            // Image
            $img = !empty($row['couverture']) ? htmlspecialchars($row['couverture']) : 'default.jpg';
            echo "<img src='images/" . $img . "' alt='" . htmlspecialchars($row['titre']) . "' class='result-cover-thumb'>";
            
            echo "<div class='result-text'>";
            echo "<h3>" . htmlspecialchars($row['titre']) . "</h3>";
            echo "<p>" . htmlspecialchars($row['auteur']) . "</p>";
            echo "<a href='details.php?id=" . $row['id'] . "' class='btn-details'>Voir détails</a>";
            echo "</div>"; 
            echo "</article>";
        }
        echo "</div>"; 
    } else {
        echo "<p>Aucun livre disponible pour le moment.</p>";
    }
    $conn = null;
    ?>
</section>

<?php require 'footer.php'; ?>