<?php
require_once '../includes/session.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
forcerAuthentification();

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $produit = getProduitById($id);
    if ($produit) {
        ajouterAuPanier($id, 1);
        echo json_encode(['success' => true, 'message' => $produit['nom'], 'total' => totalArticlesPanier()]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Produit introuvable']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
}
?>