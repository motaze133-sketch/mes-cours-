<?php
if (!isset($user)) {
    $user = getUtilisateurCourant();
}
$cartCount = totalArticlesPanier();
?>
<header class="main-header">
    <div class="container header-inner">
        <div class="logo"><h1>⚡ TechMarket</h1></div>
        <div class="search-bar">
            <input type="text" id="searchInputGlobal" placeholder="Rechercher un produit...">
            <button id="searchBtnGlobal"><i class="fas fa-search"></i></button>
        </div>
        <div class="nav-menu">
            <ul>
                <li><a href="index.php">Boutique</a></li>
                <li><a href="index.php?cat=composant">Composants</a></li>
                <li><a href="index.php?cat=smartphone">Smartphones</a></li>
                <li><a href="index.php?cat=gaming">Promotions</a></li>
            </ul>
        </div>
        <div class="header-icons">
            <div class="icon-btn" style="display:flex; align-items:center; gap:8px;">
                <i class="far fa-user"></i>
                <span><?= htmlspecialchars($user['nom'] ?? '') ?></span>
            </div>
            <a href="panier.php" class="icon-btn">
                <i class="fas fa-shopping-bag"></i>
                <span class="cart-count" id="cartCounter"><?= $cartCount ?></span>
            </a>
            <a href="mes_commandes.php" class="icon-btn" title="Mes commandes"><i class="fas fa-file-invoice"></i></a>
            <a href="logout.php" class="icon-btn" style="color:#FF453A;"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</header>