<?php
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
forcerAuthentification();

$user = getUtilisateurCourant();
$commandes = getCommandesByUser($user['id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mes commandes - TechMarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .orders-table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 24px; overflow: hidden; }
        .orders-table th, .orders-table td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border-subtle); }
        .orders-table th { background: #0F1115; font-weight: 600; }
        .status { display: inline-block; padding: 4px 12px; border-radius: 40px; font-size: 0.75rem; font-weight: 600; }
        .status.payee { background: var(--accent-neon); color: #000; }
        .btn-view { background: var(--accent-blue); padding: 6px 16px; border-radius: 40px; color: white; text-decoration: none; font-size: 0.8rem; }
    </style>
</head>
<body>
<?php include 'inc_header.php'; ?>
<main class="container">
    <h1 class="section-title">📦 Mes commandes</h1>
    <?php if (empty($commandes)): ?>
        <p>Aucune commande passée pour le moment.</p>
        <a href="index.php" class="cta-button">Découvrir nos produits</a>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr><th>N° commande</th><th>Date</th><th>Montant</th><th>Statut</th><th>Facture</th></tr>
            </thead>
            <tbody>
            <?php foreach ($commandes as $c): ?>
                <tr>
                    <td>#<?= $c['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                    <td><?= number_format($c['montant_total'], 2) ?> €</td>
                    <td><span class="status <?= $c['statut'] ?>"><?= $c['statut'] ?></span></td>
                    <td><a href="facture.php?commande=<?= $c['id'] ?>" class="btn-view"><i class="fas fa-file-pdf"></i> Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
<?php include 'inc_footer.php'; ?>