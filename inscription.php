<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/utilisateurs.php';

// Déjà connecté. rien à faire ici
if (utilisateurConnecte() !== null) {
    rediriger('index.php');
}

$erreurs = [];
$nom = '';
$prenom = '';
$email = '';
$telephone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et nettoyer les champs du formulaire. (sauf le mot de passe qui ne passe pas par trim())
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Vérifications
    if ($nom === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $erreurs['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
    }

    if ($prenom === '') {
        $erreurs['prenom'] = 'Le prénom est obligatoire.';
    } elseif (mb_strlen($prenom) > 100) {
        $erreurs['prenom'] = 'Le prénom ne doit pas dépasser 100 caractères.';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erreurs['email'] = "L'adresse email n'est pas valide.";
    } elseif (emailDejaUtilise($pdo, $email)) {
        $erreurs['email'] = 'Cette adresse email est déjà utilisée par un autre compte.';
    }

    if (mb_strlen($telephone) > 20) {
        $erreurs['telephone'] = 'Le numéro de téléphone ne doit pas dépasser 20 caractères.';
    }

    if (mb_strlen($motDePasse) < 8) {
        $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif ($motDePasse !== $confirmation) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
    }

    // Enregistrer si tout est correct
    if (count($erreurs) === 0) {
        try {
            $id = creerUtilisateur($pdo, $nom, $prenom, $email, videEnNull($telephone), $motDePasse);

            // Connexion directe après l'inscription.
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = [
                'id_utilisateur' => $id,
                'prenom' => $prenom,
                'role' => 'membre',
            ];

            ajouterFlash('succes', 'Bienvenue ' . $prenom . ', votre compte est créé !');
            rediriger('index.php');
        } catch (PDOException $e) {
            // Deux inscriptions en même temps avec le même email impossible. La contrainte UNIQUE bloque la seconde.
            if ($e->errorInfo[1] === 1062) {
                $erreurs['email'] = 'Cette adresse email est déjà utilisée par un autre compte.';
            } else {
                throw $e;
            }
        }
    }
}

$titre = 'Inscription';
$pageActive = 'inscription';
require __DIR__ . '/includes/header.php';
?>

<section class="boite boite--etroite">
    <h1>Créer un compte</h1>
    <p class="aide">Les champs marqués <span class="obligatoire">*</span> sont obligatoires.</p>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>

        <div class="formulaire__ligne">
            <div class="champ <?= isset($erreurs['prenom']) ? 'champ--erreur' : '' ?>">
                <label for="prenom">Prénom <span class="obligatoire">*</span></label>
                <input type="text" id="prenom" name="prenom" value="<?= e($prenom) ?>" maxlength="100" required>
                <?php if (isset($erreurs['prenom'])): ?>
                    <p class="champ-erreur"><?= e($erreurs['prenom']) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['nom']) ? 'champ--erreur' : '' ?>">
                <label for="nom">Nom <span class="obligatoire">*</span></label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="100" required>
                <?php if (isset($erreurs['nom'])): ?>
                    <p class="champ-erreur"><?= e($erreurs['nom']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="champ <?= isset($erreurs['email']) ? 'champ--erreur' : '' ?>">
            <label for="email">Email <span class="obligatoire">*</span></label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="255" required>
            <?php if (isset($erreurs['email'])): ?>
                <p class="champ-erreur"><?= e($erreurs['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['telephone']) ? 'champ--erreur' : '' ?>">
            <label for="telephone">Téléphone <span class="facultatif">(facultatif)</span></label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($telephone) ?>" maxlength="20">
            <?php if (isset($erreurs['telephone'])): ?>
                <p class="champ-erreur"><?= e($erreurs['telephone']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Les mots de passe ne sont jamais réaffichés -->
        <div class="champ <?= isset($erreurs['mot_de_passe']) ? 'champ--erreur' : '' ?>">
            <label for="mot_de_passe">Mot de passe <span class="obligatoire">*</span></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>
            <p class="aide">Au moins 8 caractères.</p>
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <p class="champ-erreur"><?= e($erreurs['mot_de_passe']) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['confirmation']) ? 'champ--erreur' : '' ?>">
            <label for="confirmation">Confirmer le mot de passe <span class="obligatoire">*</span></label>
            <input type="password" id="confirmation" name="confirmation" required>
            <?php if (isset($erreurs['confirmation'])): ?>
                <p class="champ-erreur"><?= e($erreurs['confirmation']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn--large">Créer mon compte</button>
    </form>

    <p class="boite__pied">Déjà inscrit ? <a href="<?= BASE_URL ?>connexion.php">Se connecter</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
