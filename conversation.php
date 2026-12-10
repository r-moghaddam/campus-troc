<?php
// Conversation entre moi et un interlocuteur, au sujet d'une annonce.
// conversation.php?annonce=ID&avec=ID_INTERLOCUTEUR
// Un acheteur peut omettre "avec" : l'interlocuteur est alors l'auteur de l'annonce
// (c'est ainsi qu'on démarre une conversation depuis la page d'une annonce).
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces_membre.php';
require_once __DIR__ . '/includes/utilisateurs.php';
$moi = exigerConnexion();
$moiId = (int) $moi['id_utilisateur'];

$idAnnonce = filter_var($_GET['annonce'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$annonce = $idAnnonce !== false ? trouver_annonce($pdo, $idAnnonce) : null;
if ($annonce === null) {
    pageIntrouvable("Cette conversation n'existe pas.");
}
$auteurId = (int) $annonce['id_utilisateur'];

$avecParam = null;
if (isset($_GET['avec'])) {
    $avecParam = filter_var($_GET['avec'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($avecParam === false) {
        pageIntrouvable("Cette conversation n'existe pas.");
    }
}

if ($moiId === $auteurId) {
    // L'auteur ne peut que répondre à quelqu'un qui lui a écrit.
    if ($avecParam === $moiId) {
        ajouterFlash('erreur', 'Vous ne pouvez pas vous écrire à vous-même.');
        rediriger('messagerie.php');
    }
    if ($avecParam === null || !messages_conversation_existe($pdo, $idAnnonce, $moiId, $avecParam)) {
        pageIntrouvable("Cette conversation n'existe pas.");
    }
    $avecId = $avecParam;
} else {
    // Un autre utilisateur converse toujours avec l'auteur.
    if ($avecParam !== null && $avecParam !== $auteurId) {
        accesRefuse("Vous n'avez pas accès à cette conversation.");
    }
    $avecId = $auteurId;
    if (!messages_conversation_existe($pdo, $idAnnonce, $moiId, $avecId) && $annonce['statut'] !== 'en_ligne') {
        pageIntrouvable("Cette conversation n'existe pas.");
    }
}

$interlocuteur = trouverUtilisateur($pdo, $avecId);
if ($interlocuteur === null) {
    pageIntrouvable("Cette conversation n'existe pas.");
}

$urlConversation = 'conversation.php?annonce=' . $idAnnonce . '&avec=' . $avecId;
$erreurs = [];
$contenu = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contenu = (string) ($_POST['contenu'] ?? '');
    $erreur = messages_valider_contenu($contenu);
    if ($erreur !== null) {
        $erreurs[] = $erreur;
    } else {
        try {
            messages_envoyer($pdo, $idAnnonce, $moiId, $avecId, $contenu);
            ajouterFlash('succes', 'Message envoyé.');
            rediriger($urlConversation);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erreurs[] = "Le message n'a pas pu être envoyé. Réessayez plus tard.";
        }
    }
}

// Ouvrir la conversation = lire les messages reçus (avant l'en-tête, qui affiche le compteur).
try {
    messages_marquer_lus($pdo, $idAnnonce, $moiId, $avecId);
    $messages = messages_fil($pdo, $idAnnonce, $moiId, $avecId);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $messages = [];
    $erreurs[] = 'Les messages sont momentanément indisponibles.';
}

$titre = 'Conversation';
$pageActive = 'messagerie';
require __DIR__ . '/includes/header.php';
?>
<p><a href="<?= BASE_URL ?>messagerie.php">&larr; Messagerie</a></p>
<h1>Conversation avec <?= e($interlocuteur['prenom'] . ' ' . $interlocuteur['nom']) ?></h1>
<p>Au sujet de l'annonce : <a href="<?= BASE_URL ?>annonce.php?id=<?= $idAnnonce ?>"><?= e($annonce['titre']) ?></a></p>

<?php if (!$messages): ?>
    <p class="vide">Aucun message pour l'instant. Écrivez le premier !</p>
<?php else: ?>
    <div class="fil">
    <?php foreach ($messages as $m):
        $envoyeParMoi = (int) $m['id_expediteur'] === $moiId; ?>
        <div class="bulle <?= $envoyeParMoi ? 'bulle--moi' : '' ?>"><?= e($m['contenu']) ?><span class="bulle__meta"><?= $envoyeParMoi ? 'Vous' : e($interlocuteur['prenom']) ?> – <?= e(formaterDate($m['date_envoi'])) ?></span></div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(BASE_URL . $urlConversation) ?>" class="formulaire">
    <?= champCsrf() ?>
    <?php foreach ($erreurs as $err): ?><p class="alerte alerte--erreur"><?= e($err) ?></p><?php endforeach; ?>
    <div class="champ">
        <label for="contenu"><?= $messages ? 'Répondre' : 'Votre message' ?></label>
        <textarea id="contenu" name="contenu" rows="5" maxlength="<?= MESSAGE_MAX ?>" required><?= e($contenu) ?></textarea>
    </div>
    <button type="submit" class="btn">Envoyer</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
