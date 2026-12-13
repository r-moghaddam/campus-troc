# Campus Troc

Site d'annonces entre étudiants : vendre, donner, échanger des objets et des services.

Projet PHP de Bachelor 1. PRS BTC 29.1 IPSSI.
Collaborateurs : Raha Moghaddam, Anes Lyamine Oucissa, Muhametali Peker, Baker Delieu.

Technologies utilisées : PHP 8 (PDO), MySQL 8, HTML, CSS.

![Page d'accueil du site Campus Troc](docs/accueil.png)

## Installation (WampServer, PHP 8, MySQL 8)

1. **Placer le dossier** `campus_troc` dans le dossier `www` de WampServer
   (en général `C:\wamp64\www\campus_troc`).
   Avec Git : `git clone https://github.com/r-moghaddam/campus-troc.git campus_troc`

2. **Créer la base de données** : dans phpMyAdmin (http://localhost/phpmyadmin, serveur **MySQL**),
   onglet **Importer** et exécuter dans cet ordre :
   1. `sql/creation.sql` (cela crée la base `campus_troc` et ses tables)
   2. `sql/donnees.sql`

3. **Créer le fichier de configuration** : copier `includes/config.example.php`
   sous le nom `includes/config.php`, dans le même dossier.
   - Avec WampServer et ses réglages par défaut, il n'y a rien à modifier.
   (`config.php` n'est pas envoyé sur Git (il est dans `.gitignore`) :
   Chaque poste a ses propres identifiants. Seul le modèle `config.example.php` est partagé.)

4. Ouvrir http://localhost/campus_troc/

## Comptes test

Tous les comptes ont le mot de passe **`Campus2026!`**

| Rôle           | Email                       |
|----------------|-----------------------------|
| Membre         | `lucas.martin@example.com`  |
| Administrateur | `sarah.dupont@example.com`  |

## Organisation du code

```
campus_troc/
├── README.md
├── .gitignore
│
├── index.php
├── categorie.php
├── recherche.php
├── annonce.php
│
├── inscription.php
├── connexion.php
├── deconnexion.php
├── mon-compte.php
│
├── annonce-publier.php
├── annonce-modifier.php
├── mes-annonces.php
├── annonce-statut.php
│
├── favoris.php
├── favori_toggle.php
├── messagerie.php
├── conversation.php
│
├── admin/
│   ├── index.php
│   └── categories.php
│
├── includes/
│   ├── init.php
│   ├── config.example.php
│   ├── config.php
│   ├── db.php
│   ├── fonctions.php
│   ├── affichage.php
│   ├── auth.php
│   ├── header.php
│   ├── footer.php
│   ├── carte-annonce.php
│   ├── formulaire_annonce.php
│   ├── actions_annonce.php
│   ├── utilisateurs.php
│   ├── annonces.php
│   ├── annonces_membre.php
│   ├── favoris.php
│   ├── messages.php
│   ├── categories.php
│   ├── statistiques.php
│   └── annonces_sans_photo.php
│
├── assets/
│   ├── css/style.css
│   └── img/
│
├── uploads/annonces/
│
├── sql/
│   ├── creation.sql
│   └── donnees.sql
│
└── docs/
    ├── accueil.png
    ├── mcd.png
    ├── mld.md
    └── requetes.sql
```
