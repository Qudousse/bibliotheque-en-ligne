<?php
/**
 * Point d'entrée commun : démarre la session, charge la connexion PDO
 * et les fonctions métier. À inclure en première ligne de chaque page.
 */
session_start();

require_once __DIR__ . '/../config/db.php';   // fournit $pdo
require_once __DIR__ . '/functions.php';
