# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | mioraduroc |
| ETU 1 (numéro étudiant du membre 1) | 4231 |
| Membre 2 (nom, prénom) | Arx300706 |
| ETU 2 (numéro étudiant du membre 2) | 4196 |
| Contexte choisi (gargote, papeterie, autre) | autre |
| Nom du projet | Volako |
| Adresse du dépôt Git | https://github.com/Arx300706/Volako.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/26 |
| 2 | Environnement installé | En cours | 07/12/26 |
| 3 | Premier « Hello » avec Flight | En cours | 07/12/26 |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | 07/12/26 |
| 5 | Modèle de données et base SQLite | En cours | 07/12/26 |
| 6 | Première entité de bout en bout (clients) | À faire | 07/12/26 |
| 7 | Authentification et rôles | À faire | 07/12/26 |
| 8 | Maquettes et retours visuels | À faire | 07/12/26 |
| 9 | Jalon de fin de séance | À faire | 07/12/26 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Armando a créé le dépôt Git et Miora a posé le squelette avec le `.gitignore`. On a ensuite écrit ensemble nos règles : quatre branches (`main`, `dev`, `release`, `hotfix`) et des messages de commit du type « fonctionnalité - description courte » (détail dans `Assets/projet.md`).

**Difficultés rencontrées :** au premier `git pull`, Git a refusé avec l'erreur « Need to specify how to reconcile divergent branches », parce que chacun de nous avait fait des commits de son côté. Il a fallu choisir explicitement entre merge et rebase ; on a opté pour le merge, plus simple à deux.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5.4)
- [ ] Composer installé (version : pas encore installé)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ ] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** sur le poste d'Armando, PHP et `pdo_sqlite` sont bons mais Composer n'est pas installé (`composer: commande introuvable`). Heureusement, le dossier `vendor/` du squelette est déjà là, donc Flight fonctionne quand même. Reste à installer Composer et à comparer nos deux environnements.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé (flightphp/core v3.17.2)
- [ ] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [ ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête HTTP (ex. `GET /`) au serveur PHP, qui la passe à `public/index.php`, point d'entrée unique. Flight cherche dans `app/config/routes.php` la route qui correspond à l'URL et à la méthode, puis exécute son contrôleur ou sa fonction. Ce code (éventuellement avec la base SQLite) construit la vue, et Flight renvoie la réponse HTML au navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir la page d'accueil et se connecter / s'inscrire | oui | oui | oui | oui |
| Gérer son salaire, ses catégories et ses dépenses (CRUD) | non | oui (les siens) | oui (les siens) | oui (les siens) |
| Consulter son tableau de bord et exporter en CSV | non | oui | oui | oui |
| Modifier son profil et mot de passe | non | oui | oui | oui |
| Voir ou modifier les données d'un autre compte | non | non | non | oui |
| Gérer les comptes utilisateurs | non | non | non | oui |

> Rôles et droits détaillés à valider ensemble au point de synchronisation n°1 : chaque requête est filtrée par `user_id`.

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Hachage des mots de passe | `password_hash()` et `password_verify()` : jamais de mot de passe en clair en base. | Documentation PHP |
| Injection SQL | Requêtes préparées PDO avec paramètres liés. | Documentation PHP (PDO) |
| Suppression logique | Colonne `deleted_at` : la ligne reste en base, ce qui permet corbeille et restauration. | TODO du projet |

---

## Étape 5 : Modèle de données et base SQLite

- [ ] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

- `users` : id, nom, email (unique), mot_de_passe_hash, role, devise, cree_le
- `categories` : id, user_id (clé étrangère), nom, budget_prevu, couleur
- `mois` : id, user_id, periode (AAAA-MM, unique par utilisateur), salaire, objectif_epargne
- `depenses` : id, user_id, category_id, montant, date, note, `deleted_at` (suppression logique)
- Clés étrangères activées (`PRAGMA foreign_keys = ON`), index sur (user_id, date). Fichier `.sqlite` non versionné.

**Difficultés rencontrées :** on a défini les tables sur le papier mais `schema.sql` n'est pas encore écrit. On veut le valider à deux avant de coder, pour ne pas avoir à tout refaire ensuite.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | pas encore | à répartir |
| Pagination | [ ] | pas encore | à répartir |
| Détail | [ ] | pas encore | à répartir |
| Page 404 pour un identifiant inexistant | [ ] | pas encore | à répartir |
| Formulaire de création avec validation côté serveur | [ ] | pas encore | à répartir |
| Modification | [ ] | pas encore | à répartir |
| Suppression avec confirmation | [ ] | pas encore | à répartir |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Dans notre projet, l'entité principale n'est pas « clients » mais les dépenses (`depenses`). On range le code en MVC (`app/controllers`, `models`, `views`), toutes les requêtes SQL sont préparées avec PDO, et la validation se fait toujours côté serveur. Un identifiant inexistant renvoie une page 404, et les erreurs techniques vont dans un journal plutôt que d'être affichées à l'utilisateur. Rien de tout ça n'est encore codé.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | pas encore | à répartir |
| Connexion avec mot de passe haché | [ ] | pas encore | à répartir |
| Déconnexion | [ ] | pas encore | à répartir |
| Protection des pages selon le rôle | [ ] | pas encore | à répartir |
| Contrôle des droits sur chaque route | [ ] | pas encore | à répartir |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Pas encore réalisé. Le test prévu : se connecter avec un compte, puis changer l'identifiant dans `/depenses/@id` pour essayer d'ouvrir la dépense d'un autre utilisateur. On s'attend à une 404 ou un refus, puisque chaque requête est filtrée par `user_id`.

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** on prévoit un gabarit commun (en-tête, menu, pied de page), des messages de succès et d'erreur avec une icône en plus de la couleur pour rester lisibles, un composant « liste vide » réutilisable, et une interface qui s'adapte au mobile. Couleurs et polices restent à choisir.

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit :** https://github.com/Arx300706/Volako/commit/b41c9dfc271303f920acbdbe72c27098c96d4502 (à mettre à jour en fin de séance)

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/26 | environ 2 h (à ajuster) | Dépôt, squelette Flight, règles de travail, TODO et répartition, remplissage de cette fiche | Base SQLite, authentification, CRUD des dépenses, tableau de bord (voir TODO) | Branches divergentes au `git pull` ; Composer pas installé |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (Miora, ETU 4231) | Squelette et `.gitignore` ; prévu : base de données, salaire et budget, dépenses, suppression, tableau de bord |
| Membre 2 (Armando, ETU 4196) | Dépôt Git ; prévu : mise en place, authentification, navigation et gabarit, profil et retours utilisateur |

---

## Bilan du binôme

**Points réussis :** on s'est bien réparti le travail dès le départ (le TODO sépare clairement ce que fait chacun), le dépôt et le squelette Flight sont en place, et on a des règles de branches et de commits claires.

**Difficultés principales du projet :** les conflits Git au début, l'installation de l'environnement (Composer), et le fait de devoir se mettre d'accord sur le schéma de la base avant que chacun avance de son côté.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** une requête arrive toujours par `public/index.php`, puis Flight l'envoie vers la bonne route. Les données d'un formulaire doivent être validées côté serveur, et l'accès à la base passe par PDO avec des requêtes préparées pour éviter les injections SQL.

**Points à reprendre avec l'enseignant :** confirmer la liste des rôles (Visiteur, Utilisateur, Gestionnaire, Administrateur) pour notre cas, et vérifier que « dépenses » à la place de « clients » convient comme première entité.
