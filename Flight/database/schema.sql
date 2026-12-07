PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS role (
    id_role INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE CHECK (nom IN ('utilisateur', 'gestionnaire', 'administrateur')),
    description TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS devise (
    id_devise INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    symbole TEXT NOT NULL,
    libelle TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS compte (
    id_compte INTEGER PRIMARY KEY AUTOINCREMENT,
    id_role INTEGER NOT NULL DEFAULT 1,
    id_devise INTEGER NOT NULL DEFAULT 1,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    mot_de_passe_hash TEXT NOT NULL,
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    date_creation TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (id_role) REFERENCES role(id_role) ON DELETE RESTRICT,
    FOREIGN KEY (id_devise) REFERENCES devise(id_devise) ON DELETE RESTRICT
);

-- Les 12 mois d'une seule année (1 = Janvier ... 12 = Décembre)
CREATE TABLE IF NOT EXISTS mois (
    id_mois INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_mois INTEGER NOT NULL UNIQUE CHECK (numero_mois BETWEEN 1 AND 12),
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS salaire (
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_compte INTEGER NOT NULL,
    id_mois INTEGER NOT NULL,
    montant_salaire REAL NOT NULL DEFAULT 0 CHECK (montant_salaire >= 0),
    date_creation TEXT NOT NULL DEFAULT (datetime('now')),
    UNIQUE (id_compte, id_mois),
    FOREIGN KEY (id_compte) REFERENCES compte(id_compte) ON DELETE CASCADE,
    FOREIGN KEY (id_mois) REFERENCES mois(id_mois) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS statut (
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS objectif (
    id_objectif INTEGER PRIMARY KEY AUTOINCREMENT,
    id_compte INTEGER NOT NULL,
    id_mois INTEGER NOT NULL,
    id_statut INTEGER NOT NULL DEFAULT 1,
    montant_epargne REAL NOT NULL DEFAULT 0 CHECK (montant_epargne >= 0),
    date_creation TEXT NOT NULL DEFAULT (datetime('now')),
    UNIQUE (id_compte, id_mois),
    FOREIGN KEY (id_compte) REFERENCES compte(id_compte) ON DELETE CASCADE,
    FOREIGN KEY (id_mois) REFERENCES mois(id_mois) ON DELETE RESTRICT,
    FOREIGN KEY (id_statut) REFERENCES statut(id_statut) ON DELETE RESTRICT
);

-- Catalogue partagé des catégories
CREATE TABLE IF NOT EXISTS categorie (
    id_categorie INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

-- Budget prévu propre à chaque compte et catégorie (optionnel si budget global suffit)
CREATE TABLE IF NOT EXISTS budget_categorie (
    id_budget INTEGER PRIMARY KEY AUTOINCREMENT,
    id_compte INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
    budget_prevu REAL NOT NULL DEFAULT 0 CHECK (budget_prevu >= 0),
    UNIQUE (id_compte, id_categorie),
    FOREIGN KEY (id_compte) REFERENCES compte(id_compte) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS depense (
    id_depense INTEGER PRIMARY KEY AUTOINCREMENT,
    id_compte INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
    id_mois INTEGER NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    montant REAL NOT NULL CHECK (montant > 0),
    date_depense TEXT NOT NULL CHECK (date_depense GLOB '[0-9][0-9][0-9][0-9]-[0-1][0-9]-[0-3][0-9]'),
    deleted_at TEXT DEFAULT NULL,
    FOREIGN KEY (id_compte) REFERENCES compte(id_compte) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie) ON DELETE RESTRICT,
    FOREIGN KEY (id_mois) REFERENCES mois(id_mois) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS audit_log (
    id_log INTEGER PRIMARY KEY AUTOINCREMENT,
    id_compte INTEGER NOT NULL,
    action TEXT NOT NULL,
    entite TEXT NOT NULL,
    entite_id INTEGER,
    details TEXT NOT NULL DEFAULT '',
    cree_le TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (id_compte) REFERENCES compte(id_compte) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_salaire_compte_mois ON salaire(id_compte, id_mois);
CREATE INDEX IF NOT EXISTS idx_objectif_compte_mois ON objectif(id_compte, id_mois);
CREATE INDEX IF NOT EXISTS idx_budget_cat_compte ON budget_categorie(id_compte);
CREATE INDEX IF NOT EXISTS idx_depense_compte_mois ON depense(id_compte, id_mois);
CREATE INDEX IF NOT EXISTS idx_depense_compte_date ON depense(id_compte, date_depense);
CREATE INDEX IF NOT EXISTS idx_depense_deleted ON depense(id_compte, deleted_at);
CREATE INDEX IF NOT EXISTS idx_audit_compte_date ON audit_log(id_compte, cree_le);