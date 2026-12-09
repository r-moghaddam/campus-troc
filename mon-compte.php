<?php
// Modifier ses informations, changer son mot de passe, supprimer son compte.
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/utilisateurs.php';

$utilisateur = exigerConnexion();
$id = $utilisateur['id_utilisateur'];

// Les informations actuelles pour préremplir le formulaire.
$compte = trouverUtilisateur($pdo, $id);

// Si le compte n'existe plus (supprimé entre-temps) -> on vide la session.
if ($compte === null) {
    $_SESSION = [];
    rediriger('connexion.php');
}

$erreursInfos = [];
$erreursMotDePasse = [];
$erreursSuppression = [];

$nom = $compte['nom'];
$prenom = $compte['prenom'];
$email = $compte['email'];
$telephone = $compte['telephone'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Modifier ses informations 
    if ($action === 'infos') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        if ($nom === '') {
            $erreursInfos['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) > 100) {
            $erreursInfos['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if ($prenom === '') {
            $erreursInfos['prenom'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($prenom) > 100) {
            $erreursInfos['prenom'] = 'Le prénom ne doit pas dépasser 100 caractères.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erreursInfos['email'] = "L'adresse email n'est pas valide.";
        } elseif ($email !== $compte['email'] && emailDejaUtilise($pdo, $email)) {
            $erreursInfos['email'] = 'Cette adresse email est déjà utilisée par un autre compte.';
        }

        if (mb_strlen($telephone) > 20) {
            $erreursInfos['telephone'] = 'Le numéro de téléphone ne doit pas dépasser 20 caractères.';
        }

        if (count($erreursInfos) === 0) {
            try {
                modifierUtilisateur($pdo, $id, $nom, $prenom, $email, videEnNull($telephone));

                // Le prénom gardé dans la session
                $_SESSION['utilisateur']['prenom'] = $prenom;

                ajouterFlash('succes', 'Vos informations ont été enregistrées.');
                rediriger('mon-compte.php');
            } catch (PDOException $e) {
                if ($e->errorInfo[1] === 1062) {
                    $erreursInfos['email'] = 'Cette adresse email est déjà utilisée par un autre compte.';
                } else {
                    throw $e;
                }
            }
        }
    }

    // Changer son mot de passe (avec l'ancien demandé)
    if ($action === 'mot_de_passe') {
        $ancien = $_POST['ancien'] ?? '';
        $nouveau = $_POST['nouveau'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        if (!password_verify($ancien, $compte['mot_de_passe'])) {
            $erreursMotDePasse['ancien'] = 'Le mot de passe actuel est incorrect.';
        }

        if (mb_strlen($nouveau) < 8) {
            $erreursMotDePasse['nouveau'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($nouveau !== $confirmation) {
            $erreursMotDePasse['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
        }

        if (count($erreursMotDePasse) === 0) {
            modifierMotDePasse($pdo, $id, $nouveau);
            ajouterFlash('succes', 'Votre mot de passe a été modifié.');
            rediriger('mon-compte.php');
        }
    }

    // Supprimer son compte (avec le mot de passe et une case à cocher)
    if ($action === 'supprimer') {
        if (!isset($_POST['confirmer'])) {
            $erreursSuppression['confirmer'] = 'Cochez la case pour confirmer la suppression.';
        }

        if (!password_verify($_POST['mot_de_passe'] ?? '', $compte['mot_de_passe'])) {
            $erreursSuppression['mot_de_passe'] = 'Le mot de passe est incorrect.';
        }

        if (count($erreursSuppression) === 0) {
            supprimerUtilisateur($pdo, $id);

            // Déconnexion (comme dans deconnexion.php)
            $_SESSION = [];
            session_destroy();
            session_start();
            ajouterFlash('succes', 'Votre compte et toutes vos données ont été supprimés.');
            rediriger('index.php');
        }
    }
}

$titre = 'Mon compte';
$pageActive = 'compte';
require __DIR__ . '/includes/header.php';
?>

<h1>Mon compte</h1>
<p class="aide">
    Membre depuis le <?= e(date('d/m/Y', strtotime($compte['date_inscription']))) ?>
    <?php if ($compte['role'] === 'admin'): ?>
        · <span class="badge badge--admin">Administrateur</span>
    <?php endif; ?>
</p>

<div class="colonnes">

    <!-- Informations -->
    <section class="boite">
        <h2>Mes informations</h2>

        <form method="post" class="formulaire">
            <?= champCsrf() ?>
            <input type="hidden" name="action" value="infos">

            <div class="formulaire__ligne">
                <div class="champ <?= isset($erreursInfos['prenom']) ? 'champ--erreur' : '' ?>">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= e($prenom) ?>" maxlength="100" required>
                    <?php if (isset($erreursInfos['prenom'])): ?>
                        <p class="champ-erreur"><?= e($erreursInfos['prenom']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="champ <?= isset($erreursInfos['nom']) ? 'champ--erreur' : '' ?>">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="100" required>
                    <?php if (isset($erreursInfos['nom'])): ?>
                        <p class="champ-erreur"><?= e($erreursInfos['nom']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="champ <?= isset($erreursInfos['email']) ? 'champ--erreur' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="255" required>
                <?php if (isset($erreursInfos['email'])): ?>
                    <p class="champ-erreur"><?= e($erreursInfos['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreursInfos['telephone']) ? 'champ--erreur' : '' ?>">
                <label for="telephone">Téléphone <span class="facultatif">(facultatif)</span></label>
                <input type="tel" id="telephone" name="telephone" value="<?= e($telephone) ?>" maxlength="20">
                <?php if (isset($erreursInfos['telephone'])): ?>
                    <p class="champ-erreur"><?= e($erreursInfos['telephone']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Enregistrer</button>
        </form>
    </section>

    <!-- Mot de passe -->
    <section class="boite">
        <h2>Changer de mot de passe</h2>

        <form method="post" class="formulaire">
            <?= champCsrf() ?>
            <input type="hidden" name="action" value="mot_de_passe">

            <div class="champ <?= isset($erreursMotDePasse['ancien']) ? 'champ--erreur' : '' ?>">
                <label for="ancien">Mot de passe actuel</label>
                <input type="password" id="ancien" name="ancien" required>
                <?php if (isset($erreursMotDePasse['ancien'])): ?>
                    <p class="champ-erreur"><?= e($erreursMotDePasse['ancien']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreursMotDePasse['nouveau']) ? 'champ--erreur' : '' ?>">
                <label for="nouveau">Nouveau mot de passe</label>
                <input type="password" id="nouveau" name="nouveau" minlength="8" required>
                <p class="aide">Au moins 8 caractères.</p>
                <?php if (isset($erreursMotDePasse['nouveau'])): ?>
                    <p class="champ-erreur"><?= e($erreursMotDePasse['nouveau']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreursMotDePasse['confirmation']) ? 'champ--erreur' : '' ?>">
                <label for="confirmation">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirmation" name="confirmation" required>
                <?php if (isset($erreursMotDePasse['confirmation'])): ?>
                    <p class="champ-erreur"><?= e($erreursMotDePasse['confirmation']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Changer le mot de passe</button>
        </form>
    </section>
</div>

<!-- Suppression -->
<section class="boite boite--danger">
    <h2>Supprimer mon compte</h2>
    <p>Cette action est définitive : vos annonces, vos photos, vos favoris et vos messages seront supprimés.</p>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>
        <input type="hidden" name="action" value="supprimer">

        <div class="champ <?= isset($erreursSuppression['mot_de_passe']) ? 'champ--erreur' : '' ?>">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <?php if (isset($erreursSuppression['mot_de_passe'])): ?>
                <p class="champ-erreur"><?= e($erreursSuppression['mot_de_passe']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ champ--case <?= isset($erreursSuppression['confirmer']) ? 'champ--erreur' : '' ?>">
            <label><input type="checkbox" name="confirmer" value="1">Je comprends que mon compte sera définitivement supprimé.</label>
            <?php if (isset($erreursSuppression['confirmer'])): ?>
                <p class="champ-erreur"><?= e($erreursSuppression['confirmer']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn--danger">Supprimer définitivement mon compte</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
