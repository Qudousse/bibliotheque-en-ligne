<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle   = 'Résultats de recherche';
$currentPage = 'resultats';

$query   = trim($_GET['q'] ?? '');
$critereGet = $_GET['critere'] ?? 'all';
$critere    = in_array($critereGet, ['all', 'titre', 'auteur'], true) ? $critereGet : 'all';

$resultats = searchBooks($pdo, $query, $critere);

include __DIR__ . '/includes/header.php';
?>

<a href="index.php" class="back-link">&larr; Retour à l'accueil</a>

<section class="search-box">
    <form action="results.php" method="get" class="search-form">
        <select name="critere">
            <option value="all" <?php echo $critere === 'all' ? 'selected' : ''; ?>>Tout (titre + auteur)</option>
            <option value="titre" <?php echo $critere === 'titre' ? 'selected' : ''; ?>>Titre</option>
            <option value="auteur" <?php echo $critere === 'auteur' ? 'selected' : ''; ?>>Auteur</option>
        </select>
        <input type="text" name="q" value="<?php echo e($query); ?>" placeholder="Rechercher un titre ou un auteur...">
        <button type="submit" class="btn">Rechercher</button>
    </form>
</section>

<h2 class="section-title">
    <?php echo count($resultats); ?> résultat(s)
    <?php if ($query !== ''): ?> pour "<?php echo e($query); ?>"<?php endif; ?>
</h2>

<?php if (empty($resultats)): ?>
    <div class="empty-state">
        <strong>Aucun livre ne correspond à votre recherche.</strong><br>
        Essayez un autre titre ou auteur, ou <a href="admin_livres.php">ajoutez cet ouvrage</a> à la base.
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Maison d'édition</th>
                    <th>Exemplaires</th>
                    <th class="actions-cell">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultats as $livre): ?>
                    <?php $hasStock = (int)$livre['nombre_exemplaire'] > 0; ?>
                    <tr>
                        <td>#<?php echo (int)$livre['id']; ?></td>
                        <td><?php echo e($livre['titre']); ?></td>
                        <td><?php echo e($livre['auteur']); ?></td>
                        <td><?php echo e($livre['maison_edition']); ?></td>
                        <td>
                            <span class="stock-badge <?php echo $hasStock ? 'in' : 'out'; ?>">
                                <?php echo (int)$livre['nombre_exemplaire']; ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a class="btn btn-sm" href="details.php?id=<?php echo (int)$livre['id']; ?>">Détails</a>
                            <a class="btn btn-sm btn-secondary" href="admin_livres.php?edit=<?php echo (int)$livre['id']; ?>">Modifier</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
