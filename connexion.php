<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/utilisateurs.php';

// Si déjà connecté -> rien à faire ici
if (utilisateurConnecte() !== null) {
    rediriger('index.php');
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $compte = trouverUtilisateurParEmail($pdo, $email);

    if ($compte !== null && password_verify($motDePasse, $compte['mot_de_passe'])) {
        // Nouvel identifiant de session à chaque connexion
        session_regenerate_id(true);

        // La session garde seulement ce dont les pages ont besoin (jamais le mot de passe).
        $_SESSION['utilisateur'] = [
            'id_utilisateur' => $compte['id_utilisateur'],
            'prenom' => $compte['prenom'],
            'role' => $compte['role'],
        ];

        ajouterFlash('succes', 'Bonjour ' . $compte['prenom'] . ', bienvenue sur ' . NOM_SITE . ' !');

        // Retour à la page demandée avant la connexion (sinon l'accueil).
        $retour = $_SESSION['retour'] ?? BASE_URL . 'index.php';
        unset($_SESSION['retour']);
        header('Location: ' . $retour);
        exit;
    }

    // Un seul message. On ne révèle si l'email existe (sinon on pourrait savoir qui a un compte)
    $erreur = 'Email ou mot de passe incorrect.';
}

$titre = 'Connexion';
$pageActive = 'connexion';
require __DIR__ . '/includes/header.php';
?>

<section class="boite boite--etroite">
    <h1>Connexion</h1>

    <?php if ($erreur !== ''): ?>
        <p class="alerte alerte--erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>

        <div class="champ">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <button type="submit" class="btn btn--large">Se connecter</button>
    </form>

    <p class="boite__pied">Pas encore de compte ?<a href="<?= BASE_URL ?>inscription.php">Créer un compte</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
