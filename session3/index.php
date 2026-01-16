<?php
require 'connexion.php';

// Récupérer les tâches par statut
$tasks = [
    'todo' => $pdo->query("SELECT * FROM taches WHERE statut = 'todo' ORDER BY date_creation DESC")->fetchAll(),
    'progress' => $pdo->query("SELECT * FROM taches WHERE statut = 'progress' ORDER BY date_creation DESC")->fetchAll(),
    'done' => $pdo->query("SELECT * FROM taches WHERE statut = 'done' ORDER BY date_creation DESC")->fetchAll()
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionnaire de Tâches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Gestionnaire de Tâches</h1>

<div class="tasks-container">
    <div class="task-column" id="todo">
        <h2>À Faire</h2>
        <?php foreach ($tasks['todo'] as $task): ?>
            <div class="task-card">
                <h3><?= htmlspecialchars($task['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                <p><strong>Priorité :</strong> <?= $task['priorite'] ?></p>
                <p><strong>Date d'échéance :</strong> <?= $task['date_echeance'] ?></p>
                <form action="traitement.php" method="post">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <button type="submit" name="change_status" value="progress">Mettre en Cours</button>
                    <button type="submit" name="change_status" value="done">Marquer Comme Terminé</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="task-column" id="progress">
        <h2>En Cours</h2>
        <?php foreach ($tasks['progress'] as $task): ?>
            <div class="task-card">
                <h3><?= htmlspecialchars($task['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                <p><strong>Priorité :</strong> <?= $task['priorite'] ?></p>
                <p><strong>Date d'échéance :</strong> <?= $task['date_echeance'] ?></p>
                <form action="traitement.php" method="post">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <button type="submit" name="change_status" value="todo">Revenir à Faire</button>
                    <button type="submit" name="change_status" value="done">Terminer</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="task-column" id="done">
        <h2>Terminé</h2>
        <?php foreach ($tasks['done'] as $task): ?>
            <div class="task-card">
                <h3><?= htmlspecialchars($task['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                <p><strong>Priorité :</strong> <?= $task['priorite'] ?></p>
                <p><strong>Date d'échéance :</strong> <?= $task['date_echeance'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
