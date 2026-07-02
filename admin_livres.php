<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle   = 'Gestion des livres';
$currentPage = 'admin_livres';

$editId   = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$editBook = $editId ? getBookById($pdo, $editId) : null;

$livres = getAllBooks($pdo);

include __DIR__ . '/includes/header.php';
?>

<div class="tabs">
    <a href="admin_livres.php" class="active">📖 Livres</a>
    <a href="admin_lecteurs.php">👤 Lecteurs</a>
</div>

<div class="two-col">

    <div class="form-card">
        <h2 class="section-title"><?php echo $editBook ? 'Modifier le livre' : 'Ajouter un livre'; ?></h2>

        <form action="actions/<?php echo $editBook ? 'livre_update.php' : 'livre_add.php'; ?>" method="post">
            <?php if ($editBook): ?>
                <input type="hidden" name="id" value="<?php echo (int)$editBook['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="titre">Titre du livre *</label>
                <input type="text" name="titre" id="titre" required
                       value="<?php echo e($editBook['titre'] ?? ''); ?>" placeholder="Ex : Les Contemplations">
            </div>

            <div class="form-group">
                <label for="auteur">Auteur *</label>
                <input type="text" name="auteur" id="auteur" required
                       value="<?php echo e($editBook['auteur'] ?? ''); ?>" placeholder="Ex : Victor Hugo">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="maison_edition">Maison d'édition *</label>
                    <input type="text" name="maison_edition" id="maison_edition" required
                           value="<?php echo e($editBook['maison_edition'] ?? ''); ?>" placeholder="Ex : Flammarion">
                </div>
                <div class="form-group">
                    <label for="nombre_exemplaire">Exemplaires disponibles *</label>
                    <input type="number" name="nombre_exemplaire" id="nombre_exemplaire" min="0" required
                           value="<?php echo e((string)($editBook['nombre_exemplaire'] ?? '5')); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description / synopsis</label>
                <textarea name="description" id="description" placeholder="Résumé de l'ouvrage..."><?php echo e($editBook['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn"><?php echo $editBook ? 'Sauvegarder les modifications' : 'Ajouter le livre'; ?></button>
            <?php if ($editBook): ?>
                <a href="admin_livres.php" class="btn btn-secondary">Annuler</a>
            <?php endif; ?>
        </form>
    </div>

    <div>
        <h2 class="section-title">Catalogue (<?php echo count($livres); ?> titres)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Exemplaires</th>
                        <th class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $l): ?>
                        <tr>
                            <td>#<?php echo (int)$l['id']; ?></td>
                            <td><?php echo e($l['titre']); ?></td>
                            <td><?php echo e($l['auteur']); ?></td>
                            <td>
                                <span class="stock-badge <?php echo (int)$l['nombre_exemplaire'] > 0 ? 'in' : 'out'; ?>">
                                    <?php echo (int)$l['nombre_exemplaire']; ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a class="btn btn-sm btn-secondary" href="admin_livres.php?edit=<?php echo (int)$l['id']; ?>">Modifier</a>
                                <form action="actions/livre_delete.php" method="post"
                                      data-confirm="Supprimer ce livre ? Ses emprunts en cours seront aussi supprimés.">
                                    <input type="hidden" name="id" value="<?php echo (int)$l['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="js/app.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
