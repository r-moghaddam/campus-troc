<?php
// Appelée par le bouton "Déconnexion" de l'en-tête. en POST (jeton CSRF vérifié par init.php)
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();

    // Nouvelle session vide pour pouvoir y ranger le message
    session_start();
    ajouterFlash('succes', 'Vous êtes déconnecté. À bientôt !');
}

rediriger('index.php');
