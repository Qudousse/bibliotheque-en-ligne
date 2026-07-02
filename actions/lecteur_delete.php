<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_lecteurs.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

try {
    deleteReader($pdo, $id);
    setFlash('success', 'Le lecteur a été supprimé avec succès.');
} catch (Exception $e) {
    setFlash('error', 'Erreur : ' . $e->getMessage());
}

header('Location: ../admin_lecteurs.php');
exit;
