<?php
/** @var array $annonce */
// Une carte d'annonce. À inclure dans une boucle foreach sur $annonces,
// avec un require de ce fichier à chaque tour (voir index.php).
// La variable $annonce doit contenir : id_annonce, titre, prix, ville, date_publication
// et si possible : categorie, chemin (photo principale) et statut.
?>

<article class="carte">
    <a class="carte__lien" href="<?= BASE_URL ?>annonce.php?id=<?= (int) $annonce['id_annonce'] ?>">
        <img class="carte__photo" src="<?= e(urlPhoto($annonce['chemin'] ?? null)) ?>" alt="">
        <div class="carte__corps">
            <?php if (isset($annonce['categorie'])): ?>
                <p class="carte__categorie"><?= e($annonce['categorie']) ?></p>
            <?php endif; ?>

            <h3 class="carte__titre"><?= e($annonce['titre']) ?></h3>

            <p class="carte__prix <?= $annonce['prix'] == 0 ? 'prix--don' : '' ?>">
                <?= e(formaterPrix($annonce['prix'])) ?>
            </p>

            <p class="carte__meta">
                <?= e($annonce['ville']) ?> · le <?= e(formaterDateCourte($annonce['date_publication'])) ?>
            </p>

            <?php if (isset($annonce['statut']) && $annonce['statut'] !== 'en_ligne'): ?>
                <span class="badge badge--<?= e($annonce['statut']) ?>"><?= e(libelleStatut($annonce['statut'])) ?></span>
            <?php endif; ?>
        </div>
    </a>
</article>
