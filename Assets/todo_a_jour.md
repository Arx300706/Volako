# Volako · Plan de développement et suivi (Étapes 6 à 9)

> Document partagé du binôme — Aligné sur la base SQLite (`compte`, `mois`, `salaire`, `objectif`, `categorie`, `budget_categorie`, `depense`, `audit_log`) et la feuille de suivi.

## Identité & Répartition

| Champ | Valeur |
|---|---|
| **Membre 1 (ETU 1)** | `mioraduroc` — **ETU004231** (Données métier, budgets, dépenses, tableau de bord) |
| **Membre 2 (ETU 2)** | `Arx300706` — **ETU004196** (Socle, authentification, rôles, layout & UI) |
| **Projet** | **Volako** (FlightPHP + SQLite + PDO) |
| **Dépôt Git** | https://github.com/Arx300706/Volako |

### Règles communes du binôme
- [ ] Une branche par tâche (`feat/depenses`, `feat/auth`, `feat/dashboard`…), fusion dans `main` via Pull Request relue par l'autre membre.
- [ ] Ne jamais commiter `*.sqlite` ni `.env` (garder `schema.sql`, `seed.sql`, `init.php`).
- [ ] Toutes les requêtes SQL sont préparées (`PDO`) avec `PRAGMA foreign_keys = ON` et filtrées par `id_compte`.
- [ ] Validation systématique côté serveur (en plus de HTML5) et échappement `htmlspecialchars()` à l'affichage.
- [ ] Convention de routes : `/login`, `/register`, `/logout`, `/mois`, `/categories`, `/depenses`, `/depenses/nouveau`, `/depenses/@id`, `/depenses/@id/modifier`, `/depenses/@id/supprimer`, `/depenses/corbeille`, `/dashboard`, `/profil`.

---

## Vue d'ensemble des étapes restantes

| # | Étape | Responsable principal | Statut | Date de fin |
|---|---|---|---|---|
| 6 | Première entité de bout en bout (`depense` + budgets) | ETU004231 | En cours | … |
| 7 | Authentification, rôles et sécurité | ETU004196 (protection routes par les deux) | À faire | … |
| 8 | Maquettes, retours visuels et profil | ETU004196 (états vides/messages par les deux) | À faire | … |
| 9 | Jalon final, intégration et soutenance | Les deux | À faire | … |

---

## Étape 6 · Première entité de bout en bout (`depense`) & Budgets

> *Note : En attendant la livraison de l'Étape 7 (`currentUserId()` via `$_SESSION`), utiliser le compte de test `id_compte = 1` issu de `seed.sql`.*

### 6.1 Grille officielle d'évaluation (Étape 6)

| Fonction | Fait | Date | Réalisé par |
|---|---|---|---|
| Liste (`GET /depenses` avec jointures `categorie` et `mois`, `deleted_at IS NULL`) | [ ] | … | ETU 1 |
| Pagination (`?page=1`, `LIMIT` / `OFFSET` SQL + navigation Précédent / Suivant) | [ ] | … | ETU 1 |
| Détail (`GET /depenses/@id` vérifiant `id_compte`) | [ ] | … | ETU 1 |
| Page 404 pour un identifiant inexistant, supprimé ou d'un autre compte | [ ] | … | ETU 1 |
| Formulaire de création avec validation côté serveur (`GET /depenses/nouveau` + `POST /depenses`) | [ ] | … | ETU 1 |
| Modification (`GET /depenses/@id/modifier` + `POST /depenses/@id/modifier`) | [ ] | … | ETU 1 |
| Suppression logique avec confirmation (`POST /depenses/@id/supprimer` → `deleted_at`) | [ ] | … | ETU 1 |

### 6.2 Détail technique à coder (ETU004231)
- [ ] **Salaire et budgets (`BudgetModel` / `BudgetController`)** :
  - [ ] Sélecteur de mois (`GET /mois?mois=1..12`)
  - [ ] Saisie et mise à jour du salaire (`salaire.montant_salaire`) et de l'objectif d'épargne (`objectif.montant_epargne`)
  - [ ] Gestion des catégories (`categorie.libelle`) et des budgets prévus par compte (`budget_categorie.budget_prevu`)
- [ ] **Dépenses (`DepenseModel` / `DepenseController`)** :
  - [ ] Ajout d'une dépense (`montant > 0`, `date_depense` au format `AAAA-MM-JJ`, `id_categorie`, `id_mois`, `description`) + journalisation dans `audit_log`
  - [ ] Filtres par catégorie (`id_categorie`), mois (`id_mois`), recherche texte et tri conservés dans l'URL
  - [ ] Corbeille (`GET /depenses/corbeille`) et restauration (`POST /depenses/@id/restaurer` → `deleted_at = NULL`)
  - [ ] Message clair quand la liste est vide

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**
> *(À compléter une fois l'Étape 6 terminée)*
> …

---

## Étape 7 · Authentification, rôles et contrôle d'accès

### 7.1 Grille officielle d'évaluation (Étape 7)

| Fonction | Fait | Date | Réalisé par |
|---|---|---|---|
| Inscription (`POST /register` avec `password_hash()` dans `compte`) | [ ] | … | ETU 2 |
| Connexion avec mot de passe haché (`password_verify()`, message générique, limite de tentatives) | [ ] | … | ETU 2 |
| Déconnexion (`POST /logout`, destruction propre de session) | [ ] | … | ETU 2 |
| Protection des pages selon le rôle (`utilisateur`, `gestionnaire`, `administrateur`) | [ ] | … | ETU 2 |
| Contrôle des droits sur chaque route (middleware `auth` + vérification `id_compte` sur chaque requête) | [ ] | … | Les deux |

### 7.2 Détail technique à coder
- [ ] **ETU004196** : Session sécurisée (`HttpOnly`, `session_regenerate_id(true)`), helper `currentUserId()`, protection CSRF partagée sur tous les formulaires `POST`.
- [ ] **ETU004196** : Espace administrateur (lister, activer/désactiver `compte.actif`, changer `compte.id_role`) et vue statistiques globales anonymisées pour `gestionnaire`.
- [ ] **ETU004231** : Brancher le vrai `currentUserId()` dans `BudgetController` et `DepenseController` et vérifier que l'accès à `/depenses/@id` d'un autre compte renvoie `404` / `403`.

**Test de sécurité réalisé (ex. changer l'identifiant dans l'adresse `/depenses/2`) et résultat :**
> *(À compléter après test)*
> …

---

## Étape 8 · Maquettes, retours visuels, profil et tableau de bord

### 8.1 Grille officielle d'évaluation (Étape 8)

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt (`docs/maquettes/`) — *ETU 2*
- [ ] Messages de succès et d'erreur présents (messages flash avec icône + couleur) — *ETU 2 & ETU 1*
- [ ] État « liste vide » présent sur les dépenses, catégories et corbeille — *ETU 1 & ETU 2*
- [ ] Indicateur de chargement ou retour visuel après chaque action (PRG + confirmation) — *ETU 2 & ETU 1*

### 8.2 Fonctionnalités complémentaires à finaliser
- [ ] **ETU004196 — Layout & Profil** :
  - [ ] Gabarit commun (en-tête, navigation conditionnelle connecté/visiteur, pied de page, CSS responsive mobile)
  - [ ] Page `/profil` : modifier nom, prénom, e-mail, devise (`compte.id_devise` : Ar, €…) et mot de passe (avec vérification de l'ancien)
  - [ ] Page 404 personnalisée et gestion globale des erreurs
- [ ] **ETU004231 — Tableau de bord (`GET /dashboard`)** :
  - [ ] Indicateurs du mois : salaire reçu, total dépensé (`deleted_at IS NULL`), **reste à dépenser**, **épargne possible**
  - [ ] Répartition par catégorie (budget prévu vs réel dépensé) + graphique (anneau ou barres)
  - [ ] Alertes visuelles en cas de dépassement d'un budget catégorie ou de reste à dépenser faible
  - [ ] Raccourci rapide « Ajouter une dépense »

**Décisions de design prises (couleurs, polices, composants) :**
> …

---

## Étape 9 · Jalon final, intégration et finitions

### 9.1 Grille officielle d'évaluation (Étape 9)

- [ ] Dépôt Git propre, avec un historique de commits lisible sur `main`
- [ ] `README.md` complet expliquant comment installer, initialiser SQLite (`php database/init.php`) et lancer le projet (`php -S localhost:8000 -t public`)
- [ ] Base SQLite créée par script (`schema.sql` + `seed.sql` + `init.php`)
- [ ] Liste des dépenses (`depense`) affichée depuis la base avec pagination, CRUD et droits actifs

### 9.2 Vérifications finales avant rendu (Les deux)
- [ ] **ETU004231** : Export CSV des dépenses du mois (`GET /depenses/export?mois=...`)
- [ ] **ETU004231** : Tests des cas limites (mois sans salaire saisi, montant `0` ou négatif, liste vide, pagination sur > 20 dépenses)
- [ ] **ETU004196** : Revue sécurité finale (CSRF sur chaque `POST`, isolation entre comptes, accessibilité et mobile)
- [ ] **Les deux** : Test complet de bout en bout (Inscription → Connexion → Salaire & objectif → Catégories → Ajout/Modification/Suppression dépense → Tableau de bord → Export CSV → Déconnexion)

**Adresse du dernier commit :** `…`

---

## Journal de séance

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | … | Étapes 1 à 5 terminées (`schema.sql`, `seed.sql`, `init.php`, connexion PDO) | Démarrer Étape 6 (`DepenseModel`, `DepenseController`, vues) | Aucun |
| … | … | … | … | … |