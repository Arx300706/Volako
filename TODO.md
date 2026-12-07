# Volako · TODO (FlightPHP + SQLite)

Application web de gestion du budget mensuel d'un salarié : salaire reçu, dépenses par catégorie (loyer, nourriture, connexion, plaisirs…), reste à dépenser et épargne possible.

## Répartition

| Personne | Rôle | Phases |
|---|---|---|
| **ETU004196** | Socle, sécurité et expérience utilisateur | 0, 2, 3, 8 |
| **ETU004231** | Données métier et fonctionnalités budgétaires | 1, 4, 5, 6, 7 |
| **Les deux** | Intégration et finitions | 9 |

Légende : `[ ]` à faire · `[x]` terminé ·  dépend d'une autre tâche

## Règles de travail communes
- [ ] Une branche par tâche (`feat/auth`, `feat/depenses`…), fusion dans `main` par pull request relue par l'autre personne
- [ ] Ne jamais commiter le fichier `.sqlite` ni le `.env`
- [ ] Toute requête SQL est préparée (PDO) et filtrée par `user_id`
- [ ] Validation toujours côté serveur, en plus du client

## Point de synchronisation n°1 (à faire ensemble, 30 min)
- [ ] Valider le schéma des tables (voir phase 1) avant que chacun code
- [ ] Convention de nommage des routes : `/login`, `/depenses`, `/depenses/@id`, `/categories`, `/mois`, `/profil`
- [ ] Convention pour les messages flash : `Flight::flash('succes'|'erreur', 'texte')` (écrit par ETU004196, utilisé par les deux)

---

## ETU004196 · Socle, sécurité, expérience utilisateur

### Phase 0 · Mise en place (à faire en premier, débloque ETU004231)
- [ ] Installer Composer, puis `composer require mikecao/flight`
- [ ] Créer la structure : `public/` (index.php, css, js), `app/` (controllers, models, views), `database/`, `config/`
- [ ] `public/index.php` comme point d'entrée unique, lancement avec `php -S localhost:8000 -t public`
- [ ] Connexion PDO SQLite dans `config/` avec clés étrangères activées (`PRAGMA foreign_keys = ON`)
- [ ] `.gitignore` (vendor, `*.sqlite`, `.env`) et `.env` pour le secret de session
- [ ] README : installation et lancement

### Phase 2 · Authentification et autorisation (besoins 1 et 2)  après phase 1 (table `users`)
- [ ] Inscription avec `password_hash()` et création des catégories par défaut
- [ ] Connexion et déconnexion avec session sécurisée (cookie HttpOnly, `session_regenerate_id`)
- [ ] Message d'erreur générique à la connexion (pas de « e-mail inconnu »)
- [ ] Limite de tentatives de connexion
- [ ] Middleware `auth` pour protéger les pages et routes
- [ ] Protection CSRF sur tous les formulaires (fonction partagée avec ETU004231)
- [ ] Fonction utilitaire `currentUserId()` utilisée par toutes les requêtes

### Phase 3 · Navigation et gabarit (besoin 3)
- [ ] Layout commun : en-tête, menu (Tableau de bord, Dépenses, Catégories, Mois, Profil), pied de page
- [ ] Menu différent selon connecté ou non
- [ ] Page d'accueil publique de présentation de Volako
- [ ] Page 404 avec lien de retour
- [ ] Feuille de style de base (couleurs, boutons, formulaires, tableaux), adaptée au mobile

### Phase 8 · Profil et retour utilisateur (besoins 9 et 10)
- [ ] Modifier le nom et l'e-mail
- [ ] Changer le mot de passe en demandant l'ancien
- [ ] Choix de la devise (Ar, €…) et préférences, conservés après déconnexion
- [ ] Messages flash de succès et d'erreur, avec icône en plus de la couleur
- [ ] Composant « état vide » réutilisable
- [ ] Gestion globale des erreurs : message lisible pour l'utilisateur, détail technique dans un journal

---

## ETU004231 · Données métier et fonctionnalités budgétaires

### Phase 1 · Base de données (à faire tôt, débloque ETU004196)
- [ ] `users` : id, nom, email (unique), mot_de_passe_hash, role, devise, cree_le
- [ ] `categories` : id, user_id, nom, budget_prevu, couleur
- [ ] `mois` : id, user_id, periode (AAAA-MM, unique par user), salaire, objectif_epargne
- [ ] `depenses` : id, user_id, category_id, montant, date, note, deleted_at
- [ ] `database/schema.sql` + script d'initialisation (`php database/init.php`)
- [ ] Index sur (user_id, date) et jeu de données de test pour développer

### Phase 4 · Salaire et budget du mois  après phases 1 et 2
- [ ] Formulaire « Saisir mon salaire du mois » avec objectif d'épargne
- [ ] Gestion des catégories : ajouter, renommer, fixer le budget prévu
- [ ] Sélecteur de mois pour consulter les mois précédents

### Phase 5 · Dépenses, cœur de l'application (besoins 4, 5, 6)
- [ ] Formulaire d'ajout : montant, catégorie, date, note (validation serveur, protection contre le double envoi)
- [ ] Liste paginée avec tri, filtre par catégorie et période, recherche
- [ ] Message clair quand la liste est vide
- [ ] Détail et modification, avec gestion de l'identifiant inexistant
- [ ] Filtres conservés dans l'URL (retour arrière et partage de lien)

### Phase 6 · Suppression (besoin 7)
- [ ] Confirmation avant suppression
- [ ] Suppression logique (`deleted_at`), corbeille et restauration
- [ ] Contrôle que la dépense appartient bien à l'utilisateur

### Phase 7 · Tableau de bord (besoin 8), remplace le carnet et la calculatrice
- [ ] Indicateurs : salaire, total dépensé, **reste à dépenser**, **épargne possible**
- [ ] Répartition par catégorie (budget prévu et réel), graphique en anneau ou barres
- [ ] Alerte quand une catégorie dépasse son budget ou que le reste devient faible
- [ ] Période et date de calcul affichées
- [ ] Totaux issus de la même requête que les listes, pour rester identiques
- [ ] Raccourci « Ajouter une dépense »

---

## Phase 9 · Intégration et finitions (les deux)
- [ ] ETU004196 : revue de sécurité (accès aux données d'un autre compte, CSRF, session)
- [ ] ETU004231 : tests des cas limites (mois sans salaire, montant négatif, liste vide, grosse liste)
- [ ] ETU004196 : adaptation mobile et accessibilité (contrastes, libellés)
- [ ] ETU004231 : export CSV des dépenses du mois
- [ ] Les deux : parcours complet de bout en bout (inscription → salaire → dépenses → tableau de bord → suppression)
- [ ] Les deux : README final avec captures d'écran

## Ordre conseillé
1. Ensemble : point de synchronisation n°1
2. En parallèle : ETU004196 phase 0, ETU004231 phase 1
3. En parallèle : ETU004196 phases 2 puis 3, ETU004231 phase 4 (en attendant `currentUserId()`, utiliser un utilisateur de test)
4. En parallèle : ETU004231 phases 5, 6, 7, ETU004196 phase 8
5. Ensemble : phase 9
