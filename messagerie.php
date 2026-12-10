<?php
require_once __DIR__ . '/includes/init.php';
$moi = exigerConnexion();

try {
    $conversations = messages_conversations($pdo, $moi['id_utilisateur']);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $conversations = [];
    ajouterFlash('erreur', 'Votre messagerie est momentanément indisponible.');
}

$titre = 'Messagerie';
$pageActive = 'messagerie';
require __DIR__ . '/includes/header.php';
?>
<h1>Messagerie</h1>

<?php if (!$conversations): ?>
    <p class="vide">Vous n'avez aucune conversation. Pour écrire à un vendeur, ouvrez une annonce et cliquez sur « Écrire au vendeur ».</p>
<?php else: ?>
    <div class="tableau-conteneur">
    <table class="tableau">
        <thead>
            <tr><th>Annonce</th><th>Interlocuteur</th><th>Dernier message</th><th class="nombre">Non lus</th></tr>
        </thead>
        <tbody>
        <?php foreach ($conversations as $c):
            $lien = BASE_URL . 'conversation.php?annonce=' . (int) $c['id_annonce'] . '&avec=' . (int) $c['id_interlocuteur']; ?>
            <tr<?= $c['nb_non_lus'] > 0 ? ' class="non-lu"' : '' ?>>
                <td><a href="<?= e($lien) ?>"><?= e($c['titre']) ?></a></td>
                <td><?= e($c['prenom'] . ' ' . $c['nom']) ?></td>
                <td><?= e(formaterDate($c['dernier_message'])) ?></td>
                <td class="nombre"><?php if ($c['nb_non_lus'] > 0): ?><span class="badge badge--non-lu"><?= (int) $c['nb_non_lus'] ?></span><?php else: ?>0<?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
