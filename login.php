<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = sha1($_POST['password']);

    $query = $pdo->prepare("SELECT * FROM users WHERE email = ? AND mdp = ?");
    $query->execute([$email, $password]);
    $user = $query->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_nom'] = $user['nom'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Email ou mot de passe incorrect !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 col-md-4 offset-md-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">Connexion</div>

        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-danger text-center"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Email :</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Mot de passe :</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
