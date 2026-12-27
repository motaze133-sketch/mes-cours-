<?php
require_once '../includes/session.php';
require_once '../includes/functions.php';
header('Content-Type: application/json');
echo json_encode(['total' => totalArticlesPanier()]);
?>