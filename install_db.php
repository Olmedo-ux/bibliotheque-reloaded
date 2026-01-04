<?php
// install_db.php
require 'config.php';

try {
    // 1. Suppression des anciennes tables si elles existent (pour repartir à zéro)
    // L'ordre est important à cause des clés étrangères
    $conn->exec("DROP TABLE IF EXISTS liste_lecture");
    $conn->exec("DROP TABLE IF EXISTS livres");
    $conn->exec("DROP TABLE IF EXISTS lecteurs");

    // 2. Création de la table Lecteurs
    $sql_lecteurs = "CREATE TABLE lecteurs (
        id SERIAL PRIMARY KEY,
        nom varchar(100),
        prenom varchar(100),
        email varchar(100),
        mot_de_passe varchar(255)
    )";
    $conn->exec($sql_lecteurs);
    echo "Table 'lecteurs' créée.<br>";

    // 3. Création de la table Livres
    $sql_livres = "CREATE TABLE livres (
        id SERIAL PRIMARY KEY,
        titre varchar(100),
        auteur varchar(100),
        description text,
        maison_edition varchar(100),
        nombre_exemplaire integer,
        couverture varchar(255)
    )";
    $conn->exec($sql_livres);
    echo "Table 'livres' créée.<br>";

    // 4. Création de la table Liste_lecture avec les relations
    $sql_liste = "CREATE TABLE liste_lecture (
        id SERIAL PRIMARY KEY,
        id_livre integer NOT NULL,
        id_lecteur integer NOT NULL,
        date_emprunt timestamp DEFAULT CURRENT_TIMESTAMP,
        date_retour timestamp DEFAULT NULL,
        CONSTRAINT fk_livre FOREIGN KEY (id_livre) REFERENCES livres (id) ON DELETE CASCADE,
        CONSTRAINT fk_lecteur FOREIGN KEY (id_lecteur) REFERENCES lecteurs (id) ON DELETE CASCADE
    )";
    $conn->exec($sql_liste);
    echo "Table 'liste_lecture' créée.<br>";

    // 5. Insertion des livres de base
    $sql_insert = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire, couverture) VALUES
    ('Dune', 'Frank Herbert', 'Un classique de la science-fiction.', 'Pocket', 5, 'dune.jpg'),
    ('1984', 'George Orwell', 'Un roman dystopique.', 'Folio', 12, '1984.jpg'),
    ('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un conte philosophique.', 'Gallimard', 20, 'petit_prince.jpg'),
    ('Fondation', 'Isaac Asimov', 'Le cycle fondateur de la science-fiction.', 'Gallimard', 8, 'fondation.jpg'),
    ('Orgueil et Préjugés', 'Jane Austen', 'Un classique de la littérature anglaise.', 'Penguin', 15, 'orgueil.jpg'),
    ('Le Nom de la rose', 'Umberto Eco', 'Un thriller médiéval philosophique.', 'Grasset', 6, 'nom_rose.jpg'),
    ('Sapiens', 'Yuval Noah Harari', 'Une brève histoire de l''humanité.', 'Albin Michel', 18, 'sapiens.jpg'),
    ('L''Étranger', 'Albert Camus', 'Roman sur l''absurdité de l''existence.', 'Gallimard', 9, 'etranger.jpg'),
    ('Vingt mille lieues sous les mers', 'Jules Verne', 'Voyage sous-marin à bord du Nautilus.', 'Hachette', 10, 'verne.jpg'),
    ('Harry Potter à l''école des sorciers', 'J.K. Rowling', 'Le début de la saga magique.', 'Gallimard', 25, 'hp.jpg')";
    
    $conn->exec($sql_insert);
    echo "✅ Succès ! Les livres ont été ajoutés.";

} catch(PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>