<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$idLivre     = (int)($_POST['id_livre'] ?? 0);
$idLecteur   = (int)($_POST['id_lecteur'] ?? 0);
$dateEmprunt = trim($_POST['date_emprunt'] ?? '');
$dateRetour  = trim($_POST['date_retour'] ?? '');

if ($idLivre <= 0 || $idLecteur <= 0 || $dateEmprunt === '' || $dateRetour === '') {
    setFlash('error', 'Veuillez remplir tous les champs du formulaire d\'emprunt.');
    header("Location: ../details.php?id={$idLivre}");
    exit;
}

try {
    addToWishlist($pdo, $idLivre, $idLecteur, $dateEmprunt, $dateRetour);
    setFlash('success', 'Le livre a été ajouté à la liste de lecture. ');
} catch (Exception $e) {
    setFlash('error', 'Erreur : ' . $e->getMessage());
}

header("Location: ../details.php?id={$idLivre}");
exit;
