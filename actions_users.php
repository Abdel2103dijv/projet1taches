<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role']!="admin") {
    header("Location: index.php");
    exit;
}
include 'db.php';

// Ajouter utilisateur
if(isset($_POST['action']) && $_POST['action']=="ajouter") {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = sha1($_POST['password']);
    $role = $_POST['role'];
    $stmt = $pdo->prepare("INSERT INTO users(nom,email,mdp,role) VALUES(?,?,?,?)");
    $stmt->execute([$nom,$email,$password,$role]);
}

// Supprimer utilisateur
if(isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    if($id != $_SESSION['user_id']) { // ne pas supprimer soi-même
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
    }
}

header("Location: users.php"); exit;
