<?php
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
forcerAuthentification();

$commandeId = (int)($_GET['commande'] ?? 0);
$user = getUtilisateurCourant();
$data = getCommandeById($commandeId, $user['id']);
if (!$data) {
    die("Commande introuvable ou accès non autorisé.");
}
$commande = $data['commande'];
$lignes = $data['lignes'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Facture #<?= $commandeId ?> - TechMarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .invoice { max-width: 900px; margin: 40px auto; background: var(--card-bg); border-radius: 32px; padding: 40px; border: 1px solid var(--border-subtle); }
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 40px; flex-wrap: wrap; }
        .invoice-addresses { display: flex; gap: 40px; margin-bottom: 40px; flex-wrap: wrap; }
        .invoice-table { width: 100%; border-collapse: collapse; margin: 30px 0; }
        .invoice-table th, .invoice-table td { padding: 12px; border-bottom: 1px solid var(--border-subtle); text-align: left; }
        .total { text-align: right; font-size: 1.2rem; font-weight: 700; color: var(--accent-neon); }
        @media print {
            body { background: white; }
            .main-header, .footer, .no-print { display: none; }
            .invoice { box-shadow: none; padding: 0; }
        }
        .btn-print { background: var(--accent-blue); border: none; padding: 10px 24px; border-radius: 40px; color: white; cursor: pointer; margin-bottom: 20px; }
    </style>
</head>
<body>
<?php include 'inc_header.php'; ?>
<main class="container">
    <div class="no-print" style="text-align: right; margin: 20px 0;">
        <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Imprimer / PDF</button>
        <a href="mes_commandes.php" class="btn-print" style="background: var(--border-subtle); text-decoration: none;">← Retour</a>
    </div>
    <div class="invoice">
        <div class="invoice-header">
            <div><h2>⚡ TechMarket</h2><p>Facture n° <?= $commandeId ?></p></div>
            <div><p><?= date('d/m/Y', strtotime($commande['date_commande'])) ?></p></div>
        </div>
        <div class="invoice-addresses">
            <div><strong>Facturé à :</strong><br><?= nl2br(htmlspecialchars($commande['adresse_facturation'])) ?></div>
            <div><strong>Livré à :</strong><br><?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></div>
        </div>
        <table class="invoice-table">
            <thead><tr><th>Produit</th><th>Quantité</th><th>Prix unitaire</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($lignes as $l): ?>
            体验
                <td><?= htmlspecialchars($l['nom']) ?></td>
                <td><?= $l['quantite'] ?></td>
                <td><?= number_format($l['prix_unitaire'], 2) ?> €</td>
                <td><?= number_format($l['prix_unitaire'] * $l['quantite'], 2) ?> €</td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total">Total : <?= number_format($commande['montant_total'], 2) ?> €</div>
        <p style="margin-top: 40px; font-size:0.8rem;">Merci de votre confiance. Paiement effectué par <?= htmlspecialchars($commande['mode_paiement']) ?>.</p>
    </div>
</main>
<?php include 'inc_footer.php'; ?>