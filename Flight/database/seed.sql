PRAGMA foreign_keys = ON;

-- 1. Référentiel des rôles
INSERT OR IGNORE INTO role (id_role, nom, description) VALUES
    (1, 'utilisateur', 'Salarié qui gère son propre budget mensuel'),
    (2, 'gestionnaire', 'Accès en lecture aux synthèses globales sans détail privé'),
    (3, 'administrateur', 'Gestion des comptes et des droits sans accès aux dépenses privées');

-- 2. Référentiel des devises
INSERT OR IGNORE INTO devise (id_devise, code, symbole, libelle) VALUES
    (1, 'MGA', 'Ar', 'Ariary malgache'),
    (2, 'EUR', '€', 'Euro'),
    (3, 'USD', '$', 'Dollar américain');

-- 3. Référentiel des 12 mois d'une seule année (Janvier à Décembre)
INSERT OR IGNORE INTO mois (id_mois, numero_mois, libelle) VALUES
    (1,  1,  'Janvier'),
    (2,  2,  'Février'),
    (3,  3,  'Mars'),
    (4,  4,  'Avril'),
    (5,  5,  'Mai'),
    (6,  6,  'Juin'),
    (7,  7,  'Juillet'),
    (8,  8,  'Août'),
    (9,  9,  'Septembre'),
    (10, 10, 'Octobre'),
    (11, 11, 'Novembre'),
    (12, 12, 'Décembre');

-- 4. Référentiel des statuts d'objectif d'épargne
INSERT OR IGNORE INTO statut (id_statut, code, libelle) VALUES
    (1, 'EN_COURS', 'En cours'),
    (2, 'ATTEINT',  'Objectif atteint'),
    (3, 'DEPASSE',  'Budget dépassé');

-- 5. Catalogue partagé des catégories de dépenses
INSERT OR IGNORE INTO categorie (id_categorie, libelle) VALUES
    (1, 'Loyer'),
    (2, 'Nourriture'),
    (3, 'Connexion internet'),
    (4, 'Transport'),
    (5, 'Plaisirs');

-- 6. Comptes de démonstration (mot de passe de test : "password")
INSERT OR IGNORE INTO compte (id_compte, id_role, id_devise, nom, prenom, email, mot_de_passe_hash, actif) VALUES
    (1, 1, 1, 'Rakoto', 'Bema', 'bema@volako.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
    (2, 3, 1, 'Admin', 'Volako', 'admin@volako.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- 7. Budgets prévus par catégorie pour Bema (id_compte = 1)
INSERT OR IGNORE INTO budget_categorie (id_budget, id_compte, id_categorie, budget_prevu) VALUES
    (1, 1, 1, 300000),
    (2, 1, 2, 250000),
    (3, 1, 3, 60000),
    (4, 1, 4, 50000),
    (5, 1, 5, 80000);

-- 8. Salaire de Bema pour Décembre (id_mois = 12)
INSERT OR IGNORE INTO salaire (id_salaire, id_compte, id_mois, montant_salaire) VALUES
    (1, 1, 12, 1200000);

-- 9. Objectif d'épargne de Bema pour Décembre (id_mois = 12, statut EN_COURS = 1)
INSERT OR IGNORE INTO objectif (id_objectif, id_compte, id_mois, id_statut, montant_epargne) VALUES
    (1, 1, 12, 1, 300000);

-- 10. Dépenses de Bema en Décembre (3 actives + 1 en corbeille via deleted_at)
INSERT OR IGNORE INTO depense (id_depense, id_compte, id_categorie, id_mois, description, montant, date_depense, deleted_at) VALUES
    (1, 1, 1, 12, 'Loyer mensuel décembre', 300000, '2026-12-02', NULL),
    (2, 1, 2, 12, 'Courses alimentaires Analakely', 45000, '2026-12-04', NULL),
    (3, 1, 3, 12, 'Forfait internet du mois', 60000, '2026-12-05', NULL),
    (4, 1, 5, 12, 'Sortie café (dans la corbeille)', 25000, '2026-12-06', '2026-12-06 18:10:00');

-- 11. Journal de traçabilité initial
INSERT OR IGNORE INTO audit_log (id_log, id_compte, action, entite, entite_id, details) VALUES
    (1, 1, 'SALAIRE_CREATE', 'salaire', 1, 'Saisie du salaire de Décembre : 1 200 000 Ar'),
    (2, 1, 'OBJECTIF_CREATE', 'objectif', 1, 'Objectif d''épargne de Décembre fixé à 300 000 Ar'),
    (3, 1, 'DEPENSE_CREATE', 'depense', 1, 'Ajout dépense 300 000 Ar (catégorie Loyer)'),
    (4, 1, 'DEPENSE_TRASH', 'depense', 4, 'Déplacement de la dépense 4 vers la corbeille');