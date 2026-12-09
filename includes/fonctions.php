<?php
// Fonctions générales qui peuvent être utilisées par toutes les pages.

// Échappe un texte avant de l'afficher dans le HTML.
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '');
}

// Redirige vers une page du site puis arrête le script
function rediriger(string $chemin): void
{
    header('Location: ' . BASE_URL . $chemin);
    exit;
}

// Un champ de formulaire facultatif laissé vide devient NULL dans la base.
function videEnNull(string $valeur): ?string
{
    return $valeur === '' ? null : $valeur;
}


// Messages Flash
// Ajoute un message à afficher sur la prochaine page ($type "succes", "erreur" ou "info").
function ajouterFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

// Renvoie les messages rangés par ajouterFlash() puis les efface pour ne les afficher qu'une fois.
function recupererFlashs(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}


// Pages d'erreur
// Page 404 : l'élément demandé n'existe pas.
function pageIntrouvable(string $message): void
{
    http_response_code(404);
    $titre = 'Page introuvable';
    $pageActive = '';
    require __DIR__ . '/header.php';
    echo '<section class="page-erreur">';
    echo '<p class="page-erreur__code">404</p>';
    echo '<h1>Page introuvable</h1>';
    echo '<p>' . e($message) . '</p>';
    echo '<a class="btn" href="' . BASE_URL . '">Retour à l\'accueil</a>';
    echo '</section>';
    require __DIR__ . '/footer.php';
    exit;
}

// Page 403 : l'utilisateur n'a pas le droit d'être ici.
function accesRefuse(string $message): void
{
    http_response_code(403);
    $titre = 'Accès refusé';
    $pageActive = '';
    require __DIR__ . '/header.php';
    echo '<section class="page-erreur">';
    echo '<p class="page-erreur__code">403</p>';
    echo '<h1>Accès refusé</h1>';
    echo '<p>' . e($message) . '</p>';
    echo '<a class="btn" href="' . BASE_URL . '">Retour à l\'accueil</a>';
    echo '</section>';
    require __DIR__ . '/footer.php';
    exit;
}


// Protection CSRF
// Le jeton de la session
function jetonCsrf(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Le champ caché à placer dans chaque formulaire POST
function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jetonCsrf() . '">';
}

// Arrête la requête si le jeton reçu n'est pas le bon.
function verifierCsrf(): void
{
    $recu = $_POST['csrf'] ?? '';

    if (!hash_equals(jetonCsrf(), $recu)) {
        http_response_code(403);
        exit('Requête refusée : le formulaire a expiré. Rechargez la page et recommencez.');
    }
}
