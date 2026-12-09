<?php
// Chaque page définit deux variables avant d'inclure l'en-tête :
//     $titre       le titre de l'onglet
//     $pageActive  le lien du menu à souligner pour la page en cours
//                  ((categories, recherche, mes-annonces, favoris, messagerie,
//                  admin, compte, connexion, inscription (ou '' pour aucune)))

$utilisateur = utilisateurConnecte();

// Pastille des messages non lus. 
// Comme $pdo n'existe pas dans les pages d'erreur 404/403 -> la pastille n'y sera simplement pas affichée.
$nbNonLus = 0;
if ($utilisateur !== null && isset($pdo)) {
    $nbNonLus = compterMessagesNonLus($pdo, $utilisateur['id_utilisateur']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="icon" href="<?= BASE_URL ?>assets/img/logo.svg" type="image/svg+xml">
</head>
<body>

<header class="entete">
    <div class="entete__ligne">
        <a class="logo" href="<?= BASE_URL ?>">
            <span class="logo__carre">CT</span>
            <span class="logo__nom"><?= NOM_SITE ?></span>
        </a>

        <nav class="menu">
            <a href="<?= BASE_URL ?>categorie.php" class="<?= $pageActive === 'categories' ? 'actif' : '' ?>">Catégories</a>
            <a href="<?= BASE_URL ?>recherche.php" class="<?= $pageActive === 'recherche' ? 'actif' : '' ?>">Recherche</a>

            <?php if ($utilisateur !== null): ?>
                <a href="<?= BASE_URL ?>mes-annonces.php" class="<?= $pageActive === 'mes-annonces' ? 'actif' : '' ?>">Mes annonces</a>
                <a href="<?= BASE_URL ?>favoris.php" class="<?= $pageActive === 'favoris' ? 'actif' : '' ?>">Mes favoris</a>
                <a href="<?= BASE_URL ?>messagerie.php" class="<?= $pageActive === 'messagerie' ? 'actif' : '' ?>">
                    Messagerie
                    <?php if ($nbNonLus > 0): ?>
                        <span class="pastille"><?= $nbNonLus ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <?php if (aLeRole(['admin'])): ?>
                <a href="<?= BASE_URL ?>admin/index.php" class="<?= $pageActive === 'admin' ? 'actif' : '' ?>">Administration</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="entete__ligne entete__ligne--compte">
        <?php if ($utilisateur !== null): ?>
            <span class="bonjour">Bonjour, <?= e($utilisateur['prenom']) ?></span>
            <a href="<?= BASE_URL ?>mon-compte.php" class="<?= $pageActive === 'compte' ? 'actif' : '' ?>">Mon compte</a>

            <!-- La déconnexion modifie l'état du site donc -> un formulaire POST -->
            <form class="form-lien" method="post" action="<?= BASE_URL ?>deconnexion.php">
                <?= champCsrf() ?>
                <button type="submit" class="lien">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="<?= BASE_URL ?>connexion.php" class="<?= $pageActive === 'connexion' ? 'actif' : '' ?>">Connexion</a>
            <a href="<?= BASE_URL ?>inscription.php" class="<?= $pageActive === 'inscription' ? 'actif' : '' ?>">Inscription</a>
        <?php endif; ?>

        <a class="btn" href="<?= BASE_URL ?>annonce-publier.php">Publier une annonce</a>
    </div>
</header>

<main class="contenu">
    <?php foreach (recupererFlashs() as $flash): ?>
        <p class="alerte alerte--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
    <?php endforeach; ?>
