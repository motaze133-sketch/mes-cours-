<?php
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
forcerAuthentification();
$user = getUtilisateurCourant();

$recherche = $_GET['q'] ?? '';
$categorie = $_GET['cat'] ?? null;
$produits = getProduits($recherche, $categorie);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechMarket | Équipements électroniques</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'inc_header.php'; ?>

<main>
    <div class="container">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <div class="hero-text">
                    <span class="hero-badge">Édition Limitée</span>
                    <h2>Neo Gamer X9<br>Ultra Performance</h2>
                    <p>Processeur Intel Core i9-14900K • RTX 4090 • Refroidissement liquide. Dominez tous les jeux.</p>
                    <button class="cta-button" id="heroCta">Acheter maintenant →</button>
                </div>
                <div class="hero-image">
                    <img src="https://picsum.photos/id/0/400/300?grayscale" alt="PC Gamer haut de gamme">
                </div>
            </div>
        </section>

        <!-- Catégories -->
        <section>
            <h2 class="section-title">Catégories phares</h2>
            <div class="categories-grid">
                <div class="category-card" data-cat="composant"><i class="fas fa-microchip"></i><h3>Processeurs</h3><p>AMD & Intel dernière génération</p></div>
                <div class="category-card" data-cat="ecran"><i class="fas fa-tv"></i><h3>Écrans</h3><p>4K, OLED, 240Hz</p></div>
                <div class="category-card" data-cat="gaming"><i class="fas fa-gamepad"></i><h3>Gaming</h3><p>PC, consoles, accessoires</p></div>
                <div class="category-card" data-cat="mobilite"><i class="fas fa-mobile-alt"></i><h3>Mobilité</h3><p>Smartphones, tablettes, wearables</p></div>
            </div>
        </section>

        <!-- Produits -->
        <section>
            <h2 class="section-title">Produits vedettes</h2>
            <div class="products-grid" id="productsGrid">
                <?php afficherCartesProduits($produits); ?>
            </div>
        </section>
    </div>
</main>

<?php include 'inc_footer.php'; ?>