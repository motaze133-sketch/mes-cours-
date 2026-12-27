<?php
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
forcerAuthentification();

$user = getUtilisateurCourant();
$panierDetails = getPanierAvecDetails();
$total = calculerTotalPanier();

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $adresseFacture = trim($_POST['adresse_facturation'] ?? '');
    $adresseLivraison = trim($_POST['adresse_livraison'] ?? '');
    $modePaiement = $_POST['mode_paiement'] ?? 'carte bancaire';
    
    if (empty($adresseFacture) || empty($adresseLivraison)) {
        $erreur = 'Veuillez renseigner les adresses de facturation et de livraison.';
    } else {
        $commandeId = creerCommande($user['id'], $adresseFacture, $adresseLivraison, $modePaiement);
        if ($commandeId) {
            $succes = "Commande validée ! Votre numéro de commande est #$commandeId.";
            $panierDetails = [];
            $total = 0;
        } else {
            $erreur = 'Erreur lors de la validation. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon panier - TechMarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .cart-container { display: flex; gap: 40px; flex-wrap: wrap; margin: 40px 0; }
        .cart-items { flex: 2; min-width: 280px; }
        .cart-summary { flex: 1; background: var(--card-bg); border-radius: 24px; padding: 24px; height: fit-content; border: 1px solid var(--border-subtle); }
        .cart-item { display: flex; gap: 20px; background: var(--card-bg); border-radius: 20px; padding: 16px; margin-bottom: 16px; border: 1px solid var(--border-subtle); }
        .cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 16px; }
        .cart-item-info { flex: 1; }
        .cart-item-price { font-weight: 700; color: var(--accent-neon); }
        .btn-checkout { background: var(--accent-neon); color: #000; width: 100%; padding: 14px; border: none; border-radius: 48px; font-weight: 700; cursor: pointer; margin-top: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group textarea, .form-group select { width: 100%; padding: 12px; background: #1A1E24; border: 1px solid var(--border-subtle); border-radius: 16px; color: white; font-family: 'Inter'; }
        .empty-cart { text-align: center; padding: 60px; }
        .success-message { background: rgba(48,209,88,0.2); border-left: 3px solid var(--accent-neon); padding: 12px 16px; border-radius: 12px; margin-bottom: 24px; color: var(--accent-neon); }
        .error-message { background: rgba(255,69,58,0.2); border-left: 3px solid #FF453A; padding: 12px 16px; border-radius: 12px; margin-bottom: 24px; color: #FF453A; }
    </style>
</head>
<body>
<?php include 'inc_header.php'; ?>
<main class="container">
    <h1 class="section-title">🛒 Mon panier</h1>
    <?php if ($succes): ?><div class="success-message"><?= htmlspecialchars($succes) ?></div><?php endif; ?>
    <?php if ($erreur): ?><div class="error-message"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
    
    <?php if (empty($panierDetails)): ?>
        <div class="empty-cart"><i class="fas fa-shopping-cart fa-3x"></i><p>Votre panier est vide.</p><a href="index.php" class="cta-button" style="display:inline-block; margin-top:20px;">Continuer vos achats</a></div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <?php foreach ($panierDetails as $item): ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($item['produit']['image_url']) ?>" alt="">
                    <div class="cart-item-info">
                        <h3><?= htmlspecialchars($item['produit']['nom']) ?></h3>
                        <p>Quantité : <?= $item['quantite'] ?></p>
                        <p class="cart-item-price"><?= number_format($item['sous_total'], 2) ?> €</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="cart-summary">
                <h3>Récapitulatif</h3>
                <p>Total : <strong style="font-size:1.5rem; color:var(--accent-neon);"><?= number_format($total, 2) ?> €</strong></p>
                <form method="POST">
                    <div class="form-group">
                        <label>Adresse de facturation</label>
                        <textarea name="adresse_facturation" rows="2" required placeholder="Votre adresse complète"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Adresse de livraison</label>
                        <textarea name="adresse_livraison" rows="2" required placeholder="Adresse de livraison"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Mode de paiement</label>
                        <select name="mode_paiement">
                            <option value="carte bancaire">💳 Carte bancaire</option>
                            <option value="paypal">PayPal</option>
                            <option value="virement">Virement</option>
                        </select>
                    </div>
                    <button type="submit" name="checkout" class="btn-checkout">Valider la commande</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php include 'inc_footer.php'; ?>