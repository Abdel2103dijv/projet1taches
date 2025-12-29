<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Récupération infos session
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];
$nom = $_SESSION['user_nom'];

// Récupérer tâche à modifier
$tache_a_modifier = null;
if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];
    $query = $pdo->prepare("SELECT * FROM tache WHERE id = ?");
    $query->execute([$id]);
    $tache_a_modifier = $query->fetch();
}

// Listes des tâches selon rôle
if ($role == "admin") {
    $taches = $pdo->query("SELECT * FROM tache ORDER BY id DESC")->fetchAll();
} else {
    $query = $pdo->prepare("SELECT * FROM tache WHERE user_id = ? ORDER BY id DESC");
    $query->execute([$user_id]);
    $taches = $query->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion de Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between mb-4">
        <h3>Bienvenue <?= $nom ?></h3>

        <div>
            <?php if ($role == "admin"): ?>
                <a href="users.php" class="btn btn-warning">Gestion Utilisateurs</a>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-danger">Déconnexion</a>
        </div>
    </div>

    <!-- FORMULAIRE -->
    <div class="card mb-4 col-md-6 offset-3">
        <div class="card-header bg-primary text-white">
            <?= $tache_a_modifier ? "Modifier une tâche" : "Ajouter une tâche" ?>
        </div>

        <div class="card-body">
            <form method="POST" action="actions.php">
                <input type="hidden" name="action" value="<?= $tache_a_modifier ? "modifier" : "ajouter" ?>">

                <?php if ($tache_a_modifier): ?>
                    <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="titre" required
                        value="<?= $tache_a_modifier['titre'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description"><?= $tache_a_modifier['description'] ?? '' ?></textarea>
                </div>

                <button class="btn btn-success w-100">
                    <?= $tache_a_modifier ? "Enregistrer" : "Ajouter la tâche" ?>
                </button>
            </form>
        </div>
    </div>

    <!-- LISTE DES TÂCHES -->
    <h4 class="mb-3">Liste des tâches</h4>

    <div class="row">
        <?php foreach ($taches as $tache): ?>
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5><?= htmlspecialchars($tache['titre']) ?></h5>
                        <p><?= htmlspecialchars($tache['description']) ?></p>

                        <span class="badge bg-<?= $tache['statut'] == "terminée" ? "success" : "warning" ?>">
                            <?= $tache['statut'] ?>
                        </span>

                        <hr>

                        <a href="index.php?modifier=<?= $tache['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                        <a href="actions.php?supprimer=<?= $tache['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer ?');">Supprimer</a>

                        <?php if ($tache['statut'] != "terminée"): ?>
                            <a href="actions.php?terminer=<?= $tache['id'] ?>" class="btn btn-success btn-sm">Terminer</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>
