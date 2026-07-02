<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle   = 'Gestion des lecteurs';
$currentPage = 'admin_lecteurs';

$lecteurs = getAllReaders($pdo);

include __DIR__ . '/includes/header.php';
?>

<div class="tabs">
    <a href="admin_livres.php">📖 Livres</a>
    <a href="admin_lecteurs.php" class="active">👤 Lecteurs</a>
</div>

<div class="two-col">

    <div class="form-card">
        <h2 class="section-title">Inscrire un nouveau lecteur</h2>

        <form action="actions/lecteur_add.php" method="post">
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" name="prenom" id="prenom" required placeholder="Ex : Marie">
            </div>
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" name="nom" id="nom" required placeholder="Ex : Curie">
            </div>
            <div class="form-group">
                <label for="email">Adresse e-mail *</label>
                <input type="email" name="email" id="email" required placeholder="Ex : marie.curie@email.com">
            </div>
            <button type="submit" class="btn">Inscrire le lecteur</button>
        </form>
    </div>

    <div>
        <h2 class="section-title">Lecteurs inscrits (<?php echo count($lecteurs); ?>)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom complet</th>
                        <th>E-mail</th>
                        <th class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lecteurs as $l): ?>
                        <tr>
                            <td>#<?php echo (int)$l['id']; ?></td>
                            <td><?php echo e($l['prenom'] . ' ' . $l['nom']); ?></td>
                            <td><?php echo e($l['email']); ?></td>
                            <td class="actions-cell">
                                <form action="actions/lecteur_delete.php" method="post"
                                      data-confirm="Supprimer ce lecteur ? Ses emprunts en cours seront aussi supprimés et les livres remis en stock.">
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
