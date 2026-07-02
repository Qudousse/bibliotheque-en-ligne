<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_lecteurs.php');
    exit;
}

$nom    = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email  = trim($_POST['email'] ?? '');

if ($nom === '' || $prenom === '' || $email === '') {
    setFlash('error', 'Veuillez remplir tous les champs obligatoires.');
    header('Location: ../admin_lecteurs.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', "L'adresse e-mail saisie n'est pas valide.");
    header('Location: ../admin_lecteurs.php');
    exit;
}

try {
    addReader($pdo, $nom, $prenom, $email);
    setFlash('success', "Le lecteur {$prenom} {$nom} a été inscrit avec succès.");
} catch (Exception $e) {
    setFlash('error', 'Erreur : ' . $e->getMessage());
}

header('Location: ../admin_lecteurs.php');
exit;
