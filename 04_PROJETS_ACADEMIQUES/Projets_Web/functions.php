<?php
require_once __DIR__ . '/../config/database.php';

// ---- PRODUITS ----
function getProduits($search = '', $categorie = null) {
    global $pdo;
    $sql = "SELECT * FROM produits WHERE 1";
    $params = [];
    if (!empty($search)) {
        $sql .= " AND nom LIKE :search";
        $params['search'] = '%' . $search . '%';
    }
    if ($categorie && in_array($categorie, ['composant','ecran','smartphone','gaming','mobilite'])) {
        $sql .= " AND categorie = :categorie";
        $params['categorie'] = $categorie;
    }
    $sql .= " ORDER BY date_creation DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProduitById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// ---- PANIER ----
function ajouterAuPanier($produitId, $quantite = 1) {
    if (!isset($_SESSION['panier'][$produitId])) {
        $_SESSION['panier'][$produitId] = 0;
    }
    $_SESSION['panier'][$produitId] += $quantite;
}

function totalArticlesPanier() {
    return array_sum($_SESSION['panier']);
}

function getPanierAvecDetails() {
    $panier = $_SESSION['panier'];
    if (empty($panier)) return [];
    $ids = array_keys($panier);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $produits = $stmt->fetchAll();
    $details = [];
    foreach ($produits as $p) {
        $qte = $panier[$p['id']];
        $details[] = [
            'produit' => $p,
            'quantite' => $qte,
            'sous_total' => $p['prix'] * $qte
        ];
    }
    return $details;
}

function calculerTotalPanier() {
    $total = 0;
    foreach (getPanierAvecDetails() as $item) {
        $total += $item['sous_total'];
    }
    return $total;
}

// ---- COMMANDES ----
function creerCommande($userId, $adresseFacturation, $adresseLivraison, $modePaiement = 'carte bancaire') {
    global $pdo;
    $panierDetails = getPanierAvecDetails();
    if (empty($panierDetails)) return false;
    $total = calculerTotalPanier();
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO commandes (user_id, montant_total, adresse_facturation, adresse_livraison, mode_paiement, statut) VALUES (?, ?, ?, ?, ?, 'payee')");
        $stmt->execute([$userId, $total, $adresseFacturation, $adresseLivraison, $modePaiement]);
        $commandeId = $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO commande_produits (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
        foreach ($panierDetails as $item) {
            $stmt->execute([$commandeId, $item['produit']['id'], $item['quantite'], $item['produit']['prix']]);
            $updateStock = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");
            $updateStock->execute([$item['quantite'], $item['produit']['id']]);
        }
        $pdo->commit();
        $_SESSION['panier'] = [];
        return $commandeId;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function getCommandesByUser($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE user_id = ? ORDER BY date_commande DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getCommandeById($commandeId, $userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE id = ? AND user_id = ?");
    $stmt->execute([$commandeId, $userId]);
    $commande = $stmt->fetch();
    if (!$commande) return null;
    $stmt = $pdo->prepare("SELECT cp.*, p.nom, p.image_url FROM commande_produits cp JOIN produits p ON cp.produit_id = p.id WHERE cp.commande_id = ?");
    $stmt->execute([$commandeId]);
    $lignes = $stmt->fetchAll();
    return ['commande' => $commande, 'lignes' => $lignes];
}

// ---- AFFICHAGE PRODUITS (HTML) ----
function afficherCartesProduits($produits) {
    if (empty($produits)) {
        echo '<div style="grid-column:1/-1; text-align:center; padding:60px;">Aucun produit trouvé 😢</div>';
        return;
    }
    foreach ($produits as $p) {
        $badgeHtml = '';
        if ($p['badge_type'] === 'new') {
            $badgeHtml = '<span class="product-badge">✨ ' . htmlspecialchars($p['badge']) . '</span>';
        } elseif ($p['badge_type'] === 'sale') {
            $badgeHtml = '<span class="product-badge sale">🔥 ' . htmlspecialchars($p['badge']) . '</span>';
        }
        $priceHtml = $p['ancien_prix'] 
            ? '<span class="old-price">' . number_format($p['ancien_prix'], 0, ',', ' ') . ' €</span> ' . number_format($p['prix'], 0, ',', ' ') . ' €' 
            : number_format($p['prix'], 0, ',', ' ') . ' €';
        echo '<div class="product-card">
                <div style="overflow:hidden; position:relative;">
                    <img class="product-img" src="' . htmlspecialchars($p['image_url']) . '" alt="' . htmlspecialchars($p['nom']) . '" loading="lazy">
                    ' . $badgeHtml . '
                </div>
                <div class="product-info">
                    <div class="product-title">' . htmlspecialchars($p['nom']) . '</div>
                    <div class="product-price">' . $priceHtml . '</div>
                    <button class="add-to-cart" data-id="' . $p['id'] . '" data-name="' . htmlspecialchars($p['nom']) . '">
                        <i class="fas fa-cart-plus"></i> Ajouter au panier
                    </button>
                </div>
            </div>';
    }
}
?>