<?php
// includes/affichage.php
// Fonctions d'affichage partagées : prix, état, statut, photos, dates.
// Elles renvoient du texte simple : on les affiche avec e(), comme les autres données.

// Les états possibles d'un objet (colonne annonce.etat)
const ETATS = [
    'comme_neuf' => 'Comme neuf',
    'tres_bon_etat' => 'Très bon état',
    'bon_etat' => 'Bon état',
    'etat_correct' => 'État correct',
];

// Les statuts possibles d'une annonce (colonne annonce.statut)
const STATUTS = [
    'en_ligne' => 'En ligne',
    'reservee' => 'Réservée',
    'vendue' => 'Vendue',
    'retiree' => 'Retirée',
];

// 25 devient 25€. 12.5 devient 12,50€. 0 devient "Don".
function formaterPrix(float $prix): string
{
    if ($prix == 0) {
        return 'Don';
    }

    if (floor($prix) == $prix) {
        $decimales = 0;
    } else {
        $decimales = 2;
    }

    return number_format($prix, $decimales, ',', ' ') . '€';
}

// bon_etat devient "Bon état". Un logement ou un service n'a pas d'état -> (NULL).
function libelleEtat(?string $etat): string
{
    if ($etat === null) {
        return '';
    }
    return ETATS[$etat] ?? $etat;
}

// reservee devient "Réservée"
function libelleStatut(string $statut): string
{
    return STATUTS[$statut] ?? $statut;
}

// url d'une photo ou de l'image par défaut (si le fichier n'existe pas).
function urlPhoto(?string $chemin): string
{
    if ($chemin !== null && file_exists(__DIR__ . '/../' . $chemin)) {
        return BASE_URL . $chemin;
    }
    return BASE_URL . 'assets/img/defaut.svg';
}

// 2026-12-02 14:10:00 devient 02/12 (cartes d'annonces)
function formaterDateCourte(string $date): string
{
    return date('d/m', strtotime($date));
}

// 2026-12-02 14:10:00 devient "02/12/2026 à 14h10" (page d'une annonce/messages)
function formaterDate(string $date): string
{
    return date('d/m/Y', strtotime($date)) . ' à ' . date('H\hi', strtotime($date));
}
