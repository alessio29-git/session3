<?php

// Validation basique
if (empty($_POST['titre']) || empty($_POST['image_url'])) {
    die("Titre et image sont obligatoires.");
}

require 'connexion.php';

$stmt = $pdo->prepare("
    INSERT INTO projets (titre, categorie, outils, description, date_creation, image_url)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $_POST['titre'],
    $_POST['categorie'],
    $_POST['outils'],
    $_POST['description'],
    $_POST['date_creation'],
    $_POST['image_url']
]);

echo "Projet ajouté avec succès !";
?>
