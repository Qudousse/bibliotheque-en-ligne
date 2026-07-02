<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle   = 'Accueil';
$currentPage = 'accueil';

$livresRecents = getAllBooks($pdo);

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Bienvenue à la Bibliothèque Municipale en Ligne</h1>
    <p>
        Parcourez notre collection, recherchez un livre par titre ou par auteur, consultez sa fiche détaillée
        et ajoutez-le à votre liste de lecture. Vous pouvez également gérer l'inventaire des livres et la liste
        des lecteurs inscrits depuis les onglets d'administration.
    </p>

    <div class="info-grid">
        <div class="info-card">
            <strong>Comment ça marche ?</strong>
            Utilisez la barre de recherche ci-dessous pour trouver un ouvrage, consultez ses détails, puis
            empruntez-le en sélectionnant un lecteur inscrit.
        </div>
        <div class="info-card">
            <strong>Gestion de la collection</strong>
            Ajoutez, modifiez ou supprimez des livres et des lecteurs depuis les pages d'administration du menu.
        </div>
    </div>
</section>

<section class="search-box">
    <form action="results.php" method="get" class="search-form">
        <select name="critere">
            <option value="all">Tout (titre + auteur)</option>
            <option value="titre">Titre</option>
            <option value="auteur">Auteur</option>
        </select>
        <input type="text" name="q" placeholder="Rechercher un titre ou un auteur (ex : Victor Hugo, Le Petit Prince)...">
        <button type="submit" class="btn">Rechercher</button>
    </form>
</section>

<section>
    <h2 class="section-title">Ouvrages à l'affiche (<?php echo count($livresRecents); ?>)</h2>

    <?php if (empty($livresRecents)): ?>
        <div class="empty-state">Aucun livre n'est encore enregistré dans la bibliothèque.</div>
    <?php else: ?>
        <div class="book-grid">
            <?php foreach ($livresRecents as $livre): ?>
                <?php $hasStock = (int)$livre['nombre_exemplaire'] > 0; ?>
                <div class="book-card">
                    <div>
                        <span class="meta">Édition : <?php echo e($livre['maison_edition']); ?></span>
                        <h3><?php echo e($livre['titre']); ?></h3>
                        <div class="author">par <?php echo e($livre['auteur']); ?></div>
                        <p class="desc"><?php echo e(mb_strimwidth($livre['description'] ?? '', 0, 120, '…')); ?></p>
                    </div>
                    <div class="card-footer">
                        <span class="stock-badge <?php echo $hasStock ? 'in' : 'out'; ?>">
                            <?php echo (int)$livre['nombre_exemplaire']; ?> exemplaire(s)
                        </span>
                        <a class="btn btn-sm" href="details.php?id=<?php echo (int)$livre['id']; ?>">Voir détails</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
