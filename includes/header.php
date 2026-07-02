<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' — Bibliothèque en ligne' : 'Bibliothèque en ligne'; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">📚 Bibliothèque Municipale</a>
        <nav class="main-nav">
            <a href="index.php" class="<?php echo ($currentPage ?? '') === 'accueil' ? 'active' : ''; ?>">Accueil</a>
            <a href="results.php" class="<?php echo ($currentPage ?? '') === 'resultats' ? 'active' : ''; ?>">Catalogue</a>
            <a href="wishlist.php" class="<?php echo ($currentPage ?? '') === 'wishlist' ? 'active' : ''; ?>">Ma liste de lecture</a>
            <a href="admin_livres.php" class="<?php echo ($currentPage ?? '') === 'admin_livres' ? 'active' : ''; ?>">Gérer les livres</a>
            <a href="admin_lecteurs.php" class="<?php echo ($currentPage ?? '') === 'admin_lecteurs' ? 'active' : ''; ?>">Gérer les lecteurs</a>
        </nav>
    </div>
</header>

<main class="container main-content">
    <?php $flash = getFlash(); ?>
    <?php if ($flash): ?>
        <div class="alert alert-<?php echo e($flash['type']); ?>">
            <?php echo e($flash['message']); ?>
        </div>
    <?php endif; ?>
