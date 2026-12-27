<?php
require_once '../includes/functions.php';
$q = $_GET['q'] ?? '';
$cat = $_GET['cat'] ?? null;
$produits = getProduits($q, $cat);
afficherCartesProduits($produits);
?>