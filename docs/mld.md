# MLD – Campus Troc

La clé primaire est <u>soulignée</u> et placée en premier, une clé étrangère est précédée d'un `#`. Une colonne peut être les deux à la fois.

## Relations

utilisateur (<u>id_utilisateur</u>, nom, prenom, email, mot_de_passe, telephone, date_inscription, role)

categorie (<u>id_categorie</u>, nom)

annonce (<u>id_annonce</u>, titre, description, prix, ville, etat, statut, date_publication, #id_utilisateur, #id_categorie)

photo (<u>id_photo</u>, chemin, ordre_affichage, #id_annonce)

favori (<u>#id_utilisateur</u>, <u>#id_annonce</u>, date_ajout)

message (<u>id_message</u>, contenu, date_envoi, est_lu, #id_expediteur, #id_destinataire, #id_annonce)

`favori` est la table d'association issue de l'association N:N « mettre en favori » : sa clé primaire est composée des deux clés étrangères.

## Clés étrangères

| Table | Clé étrangère | Référence | Accepte NULL ? |
|---|---|---|---|
| annonce | #id_utilisateur | utilisateur (id_utilisateur) | Non : une annonce a toujours un auteur |
| annonce | #id_categorie | categorie (id_categorie) | Non : une annonce est toujours dans une catégorie |
| photo | #id_annonce | annonce (id_annonce) | Non : une photo appartient toujours à une annonce |
| favori | #id_utilisateur | utilisateur (id_utilisateur) | Non : elle fait partie de la clé primaire |
| favori | #id_annonce | annonce (id_annonce) | Non : elle fait partie de la clé primaire |
| message | #id_expediteur | utilisateur (id_utilisateur) | Non : un message a toujours un expéditeur |
| message | #id_destinataire | utilisateur (id_utilisateur) | Non : un message a toujours un destinataire |
| message | #id_annonce | annonce (id_annonce) | Non : un message concerne toujours une annonce |

## Contraintes complémentaires

- **utilisateur** : email unique, téléphone facultatif, role parmi « membre » et « admin ».
- **catégorie** : nom unique.
- **annonce** : prix ≥ 0 ; etat facultatif (NULL pour un logement ou un service), sinon parmi « comme neuf », « très bon état », « bon état », « état correct », statut parmi « en ligne », « réservée », « vendue », « retirée ».
- **photo** : ordre_affichage entre 1 et 5, un seul numéro d'ordre par annonce (id_annonce, ordre_affichage unique).
- **favori** : la clé primaire composée empêche de mettre deux fois la même annonce en favori.
- **message** : l'expéditeur et le destinataire sont différents.
