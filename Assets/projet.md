# Organisation du binome
## contexte 

- Bema est un salarié qui apprend à gérer son argent pour payer son loyer, ses plaisirs et sa nourriture ,etc.. . Après avoir recu son salaire du mois, il note ses dépenses dans un petit carnet, et lorsqu'il a besoin d'argent, il calcul toutes ses dépenses du mois avec une calculatrice pour savoir combien il peut encore dépenser et combien il peut épargner.

## Nom du projet 
- Volako

## Lien dépot git ( Armando)
- https://github.com/Arx300706/Volako.git

## squelette avec gitignore (Miora)

## Règles de travail 
- branches : main , dev , release , hotfix
- message de commit commence par le nom de la fonctionnalité ou de la tâche, suivi d'un tiret et d'une description courte de ce qui a été fait. Exemple : "authentification - ajout de la page de connexion"


# Modele de données et base SQLite
## Entités et relations
- Compte : id, nom, prenom, email (unique), mot_de_passe_hash, id_role, date 
- Role : id, nom, description
- Depense : id_depense ,id_categorie, montant, date , description
- Categorie : id_categorie, libelle
- objectif : id_objectif, id_compte, montant_epargne, id_mois, date , id_statut
- Mois : id_mois, nom 
- Statut : id_statut, libelle
- salaire : id_salaire, id_compte, montant_salaire, id_mois, id_devise
- Devise : id_devise, libelle 
- depense_compte : id_depense_compte, id_compte, id_depense, id_mois 