<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php");
    exit;
}

include 'db.php';
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Utilisateurs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<h3 class="mb-3">Gestion des Utilisateurs</h3>

<a href="index.php" class="btn btn-secondary mb-3">Retour</a>

<table class="table table-striped">
<tr>
<th>Nom</th><th>Email</th><th>Rôle</th><th>Actions</th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
<td><?= $u['nom'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td>
<a href="actions_users.php?supprimer=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<div class="card col-md-5">
<div class="card-header bg-primary text-white">Ajouter un utilisateur</div>
<div class="card-body">
<form method="POST" action="actions_users.php">
<input type="hidden" name="action" value="ajouter">

<input class="form-control mb-2" name="nom" placeholder="Nom" required>
<input class="form-control mb-2" name="email" placeholder="Email" required>
<input class="form-control mb-2" name="password" placeholder="Mot de passe" required>

<select class="form-select mb-2" name="role">
<option value="utilisateur">Utilisateur</option>
<option value="admin">Admin</option>
</select>

<button class="btn btn-success w-100">Ajouter</button>
</form>
</div>
</div>

</div>

</body>
</html>
