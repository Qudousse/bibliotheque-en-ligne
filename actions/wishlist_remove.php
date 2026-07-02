<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../wishlist.php');
    exit;
}

$idLivre   = (int)($_POST['id_livre'] ?? 0);
$idLecteur = (int)($_POST['id_lecteur'] ?? 0);

try {
    removeFromWishlist($pdo, $idLivre, $idLecteur);
    setFlash('success', 'Le livre a été retourné et remis en stock.');
} catch (Exception $e) {
    setFlash('error', 'Erreur : ' . $e->getMessage());
}

header('Location: ../wishlist.php');
exit;
