<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle   = 'Ma liste de lecture';
$currentPage = 'wishlist';

$emprunts = getWishlist($pdo);

include __DIR__ . '/includes/header.php';
?>

<h1>Liste de lecture — Emprunts actifs</h1>
<p class="meta" style="margin-bottom:20px;">Suivi en temps réel des ouvrages empruntés par les lecteurs (<?php echo count($emprunts); ?> emprunt(s) actif(s)).</p>

<?php if (empty($emprunts)): ?>
    <div class="empty-state">
        <strong>Aucun emprunt actif enregistré.</strong><br>
        Rendez-vous sur la page d'accueil pour sélectionner un livre et l'emprunter.
    </div>
<?php else: ?>
    <div class="wishlist-grid">
        <?php foreach ($emprunts as $item): ?>
            <?php $overdue = strtotime($item['date_retour']) < strtotime(date('Y-m-d')); ?>
            <div class="wishlist-card">
                <span class="meta">Ouvrage emprunté</span>
                <h3><?php echo e($item['titre']); ?></h3>
                <p class="author">par <?php echo e($item['auteur']); ?></p>

                <p>
                    <span class="meta">Emprunteur</span><br>
                    <?php echo e($item['prenom'] . ' ' . $item['nom']); ?> — <?php echo e($item['email']); ?>
                </p>

                <div class="form-row">
                    <div>
                        <span class="meta">Date d'emprunt</span>
                        <p><?php echo e($item['date_emprunt']); ?></p>
                    </div>
                    <div>
                        <span class="meta">Date de retour</span>
                        <p class="<?php echo $overdue ? 'badge-overdue' : ''; ?>">
                            <?php echo e($item['date_retour']); ?><?php echo $overdue ? ' (en retard)' : ''; ?>
                        </p>
                    </div>
                </div>

                <form action="actions/wishlist_remove.php" method="post" data-confirm="Confirmez le retour de ce livre ?">
                    <input type="hidden" name="id_livre" value="<?php echo (int)$item['id_livre']; ?>">
                    <input type="hidden" name="id_lecteur" value="<?php echo (int)$item['id_lecteur']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Retourner le livre</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
