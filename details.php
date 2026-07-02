<?php
require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$livre = getBookById($pdo, $id);

if (!$livre) {
    setFlash('error', "Ce livre n'existe pas ou a été supprimé.");
    header('Location: index.php');
    exit;
}

$pageTitle   = $livre['titre'];
$currentPage = 'resultats';
$lecteurs    = getAllReaders($pdo);
$hasStock    = (int)$livre['nombre_exemplaire'] > 0;

include __DIR__ . '/includes/header.php';
?>

<a href="javascript:history.back()" class="back-link">&larr; Retour</a>

<div class="two-col">

    <div class="form-card">
        <span class="meta">Fiche détaillée de l'ouvrage — ID #<?php echo (int)$livre['id']; ?></span>
        <h1><?php echo e($livre['titre']); ?></h1>
        <p class="author">par <?php echo e($livre['auteur']); ?></p>

        <p><strong>Description :</strong><br><?php echo nl2br(e($livre['description'])); ?></p>

        <div class="form-row" style="margin-top:20px;">
            <div>
                <span class="meta">Maison d'édition</span>
                <p><?php echo e($livre['maison_edition']); ?></p>
            </div>
            <div>
                <span class="meta">Disponibilité</span>
                <p>
                    <span class="stock-badge <?php echo $hasStock ? 'in' : 'out'; ?>">
                        <?php echo $hasStock ? (int)$livre['nombre_exemplaire'] . ' exemplaire(s) disponible(s)' : 'Aucun exemplaire disponible'; ?>
                    </span>
                </p>
            </div>
        </div>
    </div>

    <div class="form-card">
        <h2 class="section-title">Ajouter à la liste de lecture (emprunt)</h2>

        <?php if (empty($lecteurs)): ?>
            <p>Aucun lecteur inscrit. <a href="admin_lecteurs.php">Inscrire un lecteur</a> avant d'emprunter.</p>
        <?php else: ?>
            <form action="actions/wishlist_add.php" method="post">
                <input type="hidden" name="id_livre" value="<?php echo (int)$livre['id']; ?>">

                <div class="form-group">
                    <label for="id_lecteur">1. Sélectionner le lecteur</label>
                    <select name="id_lecteur" id="id_lecteur" required>
                        <option value="">-- Choisissez un lecteur --</option>
                        <?php foreach ($lecteurs as $l): ?>
                            <option value="<?php echo (int)$l['id']; ?>">
                                <?php echo e($l['prenom'] . ' ' . $l['nom'] . ' (' . $l['email'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="date_emprunt">2. Date d'emprunt</label>
                        <input type="date" name="date_emprunt" id="date_emprunt" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="date_retour">3. Date de retour prévue</label>
                        <input type="date" name="date_retour" id="date_retour" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success" <?php echo $hasStock ? '' : 'disabled'; ?>>
                    <?php echo $hasStock ? "Enregistrer l'emprunt" : 'Stock épuisé pour ce livre'; ?>
                </button>
            </form>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
