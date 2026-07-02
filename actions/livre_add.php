<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_livres.php');
    exit;
}

$titre         = trim($_POST['titre'] ?? '');
$auteur        = trim($_POST['auteur'] ?? '');
$description   = trim($_POST['description'] ?? '');
$maisonEdition = trim($_POST['maison_edition'] ?? '');
$exemplaires   = (int)($_POST['nombre_exemplaire'] ?? 0);

if ($titre === '' || $auteur === '' || $maisonEdition === '') {
    setFlash('error', 'Veuillez remplir tous les champs obligatoires.');
    header('Location: ../admin_livres.php');
    exit;
}

try {
    addBook($pdo, $titre, $auteur, $description, $maisonEdition, $exemplaires);
    setFlash('success', "Le livre « {$titre} » a été ajouté avec succès.");
} catch (Exception $e) {
    setFlash('error', 'Erreur : ' . $e->getMessage());
}

header('Location: ../admin_livres.php');
exit;
