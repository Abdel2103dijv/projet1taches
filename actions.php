<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Ajouter tâche
if(isset($_POST['action']) && $_POST['action']=="ajouter") {
    extract($_POST);
    $stmt = $pdo->prepare("INSERT INTO tache(titre, description, statut, user_id) VALUES(?,?,?,?)");
    $stmt->execute([$titre, $description, $statut, $user_id]);
    header("Location: index.php"); exit;
}

// Modifier tâche
if(isset($_POST['action']) && $_POST['action']=="modifier") {
    extract($_POST);
    if($role=="admin") {
        $stmt = $pdo->prepare("UPDATE tache SET titre=?, description=?, statut=? WHERE id=?");
        $stmt->execute([$titre,$description,$statut,$id]);
    } else {
        $stmt = $pdo->prepare("UPDATE tache SET titre=?, description=?, statut=? WHERE id=? AND user_id=?");
        $stmt->execute([$titre,$description,$statut,$id,$user_id]);
    }
    header("Location: index.php"); exit;
}

// Supprimer tâche
if(isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    if($role=="admin") {
        $stmt = $pdo->prepare("DELETE FROM tache WHERE id=?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM tache WHERE id=? AND user_id=?");
        $stmt->execute([$id,$user_id]);
    }
    header("Location: index.php"); exit;
}
