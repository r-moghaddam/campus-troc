<?php
// inclus en premier par toutes les pages
// require_once __DIR__ . '/includes/init.php';        (page à la racine)
// require_once __DIR__ . '/../includes/init.php';     (page dans admin/)

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/affichage.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/messages.php';   // nécessaire pour la pastille du menu

session_start([
    'cookie_httponly' => true,     // le JavaScript de la page ne peut pas lire le cookie / protection contre le vol de session (faille XSS)
    'cookie_samesite' => 'Lax',    // le cookie n'est pas envoyé avec un POST d'un autre site / protection contre les formulaires piégés (attaque CSRF)
]);

// Chaque formulaire POST doit contenir -> champCsrf() / La vérification est faite ici pour tout le site.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
}
