<?php
require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $priorite = $_POST['priorite'];
    $date_echeance = $_POST['date_echeance'];

    // Validation côté serveur
    if (empty($titre)) {
        echo "Le titre est obligatoire.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO taches (titre, description, priorite, date_echeance) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $priorite, $date_echeance]);

        echo "Tâche ajoutée avec succès.";
    }
}
?>

<form action="ajouter.php" method="POST">
    <label for="titre">Titre :</label>
    <input type="text" name="titre" required><br>

    <label for="description">Description :</label>
    <textarea name="description"></textarea><br>

    <label for="priorite">Priorité :</label>
    <input type="number" name="priorite" min="0" max="5" value="0"><br>

    <label for="date_echeance">Date d'échéance :</label>
    <input type="date" name="date_echeance"><br>

    <input type="submit" value="Ajouter la tâche">
</form>
