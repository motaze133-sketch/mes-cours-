<?php
require_once __DIR__ . '/session.php';

function estConnecte() {
    return isset($_SESSION['user_id']);
}

function forcerAuthentification() {
    if (!estConnecte()) {
        header('Location: login.php');
        exit;
    }
}

function getUtilisateurCourant() {
    if (!estConnecte()) return null;
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, email, nom, role FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
?>