<?php
// À inclure dans la page d'une annonce (annonce.php), après avoir chargé $annonce :
//     require __DIR__ . '/includes/actions_annonce.php';   (entre balises php)
// Affiche le bouton favori et le lien "Écrire au vendeur".
require_once __DIR__ . '/favoris.php';

$moi = utilisateurConnecte();
if ($moi === null): ?>
    <p><a href="<?= BASE_URL ?>connexion.php">Connectez-vous</a>
       pour mettre cette annonce en favori ou écrire au vendeur.</p>
<?php elseif ((int) $moi['id_utilisateur'] === (int) $annonce['id_utilisateur']): ?>
    <p class="alerte alerte--info">C'est votre annonce.</p>
<?php else:
    $estFavori = favoris_existe($pdo, (int) $moi['id_utilisateur'], (int) $annonce['id_annonce']); ?>
    <div class="actions">
        <form method="post" action="<?= BASE_URL ?>favori_toggle.php">
            <?= champCsrf() ?>
            <input type="hidden" name="id_annonce" value="<?= (int) $annonce['id_annonce'] ?>">
            <input type="hidden" name="action" value="<?= $estFavori ? 'retirer' : 'ajouter' ?>">
            <button type="submit" class="btn btn--secondaire"><?= $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' ?></button>
        </form>
        <a class="btn btn--orange" href="<?= BASE_URL ?>conversation.php?annonce=<?= (int) $annonce['id_annonce'] ?>">Écrire au vendeur</a>
    </div>
<?php endif; ?>
