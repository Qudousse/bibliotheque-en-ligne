<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_livres.php');
    exit;
}

$id            = (int)($_POST['id'] ?? 0);
$titre         = trim($_POST['titre'] ?? '');
$auteur        = trim($_POST['auteur'] ?? '');
$description   = trim($_POST['description'] ?? '');
$maisonEdition = trim($_POST['maison_edition'] ?? '');
$exemplaires   = (int)($_POST['nombre_exemplaire'] ?? 0);

if ($id <= 0 || $titre === '' || $auteur === '' || $maisonEdition === '') {
    setFlash('error', 'Veuillez remplir tous les champs obligatoires.');
    header('Location: ../admin_livres.php');
    exit;
}

try {
    updateBook($pdo, $id, $titre, $auteur, $description, $maisonEdition, $exemplaires);
    setFlash('success', "Le livre « {$titre} » a été mis à jour avec succès.");
} catch (Exception $e) {
    setFlash('error', 'Erreur : ' . $e->getMessage());
}

header('Location: ../admin_livres.php');
exit;
