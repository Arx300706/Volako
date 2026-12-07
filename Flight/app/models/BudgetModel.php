<?php
declare(strict_types=1);

namespace app\models;

use PDO;
use Throwable;

class BudgetModel
{
    public function __construct(private PDO $db) {}

    public function getAllMois(): array
    {
        return $this->db->query(
            'SELECT id_mois, numero_mois, libelle
             FROM mois
             ORDER BY numero_mois ASC'
        )->fetchAll();
    }

    public function getSalaireEtObjectif(int $idCompte, int $idMois): array
    {
        $stmtSalaire = $this->db->prepare(
            'SELECT montant_salaire
             FROM salaire
             WHERE id_compte = :id_compte AND id_mois = :id_mois'
        );
        $stmtSalaire->execute([
            'id_compte' => $idCompte,
            'id_mois'   => $idMois,
        ]);
        $salaire = $stmtSalaire->fetchColumn();

        $stmtObjectif = $this->db->prepare(
            'SELECT o.montant_epargne, o.id_statut, s.libelle AS statut_libelle
             FROM objectif o
             JOIN statut s ON s.id_statut = o.id_statut
             WHERE o.id_compte = :id_compte AND o.id_mois = :id_mois'
        );
        $stmtObjectif->execute([
            'id_compte' => $idCompte,
            'id_mois'   => $idMois,
        ]);
        $objectif = $stmtObjectif->fetch();

        return [
            'montant_salaire' => $salaire !== false ? (float) $salaire : 0.0,
            'montant_epargne' => $objectif ? (float) $objectif['montant_epargne'] : 0.0,
            'statut_libelle'  => $objectif ? $objectif['statut_libelle'] : 'Non défini',
        ];
    }

    public function saveSalaireEtObjectif(
        int $idCompte,
        int $idMois,
        float $montantSalaire,
        float $montantEpargne
    ): void {
        $this->db->beginTransaction();
        try {
            $stmtS = $this->db->prepare(
                'INSERT INTO salaire (id_compte, id_mois, montant_salaire)
                 VALUES (:id_compte, :id_mois, :montant_salaire)
                 ON CONFLICT(id_compte, id_mois)
                 DO UPDATE SET montant_salaire = excluded.montant_salaire'
            );
            $stmtS->execute([
                'id_compte'       => $idCompte,
                'id_mois'         => $idMois,
                'montant_salaire' => $montantSalaire,
            ]);

            $stmtO = $this->db->prepare(
                'INSERT INTO objectif (id_compte, id_mois, id_statut, montant_epargne)
                 VALUES (:id_compte, :id_mois, 1, :montant_epargne)
                 ON CONFLICT(id_compte, id_mois)
                 DO UPDATE SET montant_epargne = excluded.montant_epargne'
            );
            $stmtO->execute([
                'id_compte'       => $idCompte,
                'id_mois'         => $idMois,
                'montant_epargne' => $montantEpargne,
            ]);

            $this->logAction(
                $idCompte,
                'UPSERT',
                'salaire_objectif',
                $idMois,
                "Mois #{$idMois} : salaire={$montantSalaire}, epargne={$montantEpargne}"
            );

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getCategoriesAvecBudget(int $idCompte): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id_categorie, c.libelle, COALESCE(bc.budget_prevu, 0) AS budget_prevu
             FROM categorie c
             LEFT JOIN budget_categorie bc
               ON bc.id_categorie = c.id_categorie AND bc.id_compte = :id_compte
             ORDER BY c.libelle ASC'
        );
        $stmt->execute(['id_compte' => $idCompte]);
        return $stmt->fetchAll();
    }

    public function saveBudgetCategorie(int $idCompte, int $idCategorie, float $budgetPrevu): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO budget_categorie (id_compte, id_categorie, budget_prevu)
             VALUES (:id_compte, :id_categorie, :budget_prevu)
             ON CONFLICT(id_compte, id_categorie)
             DO UPDATE SET budget_prevu = excluded.budget_prevu'
        );
        $stmt->execute([
            'id_compte'    => $idCompte,
            'id_categorie' => $idCategorie,
            'budget_prevu' => $budgetPrevu,
        ]);

        $this->logAction(
            $idCompte,
            'UPSERT',
            'budget_categorie',
            $idCategorie,
            "Catégorie #{$idCategorie} : budget_prevu={$budgetPrevu}"
        );
    }

    public function createCategorieAvecBudget(int $idCompte, string $libelle, float $budgetPrevu): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT OR IGNORE INTO categorie (libelle) VALUES (:libelle)'
            );
            $stmt->execute(['libelle' => $libelle]);

            $stmtId = $this->db->prepare(
                'SELECT id_categorie FROM categorie WHERE libelle = :libelle'
            );
            $stmtId->execute(['libelle' => $libelle]);
            $idCategorie = (int) $stmtId->fetchColumn();

            $this->saveBudgetCategorie($idCompte, $idCategorie, $budgetPrevu);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function renameCategorie(int $idCompte, int $idCategorie, string $nouveauLibelle): bool
    {
        // Vérifie qu'aucune autre catégorie ne porte déjà ce libellé
        $check = $this->db->prepare(
            'SELECT COUNT(*) FROM categorie WHERE libelle = :libelle AND id_categorie != :id_categorie'
        );
        $check->execute([
            'libelle'      => $nouveauLibelle,
            'id_categorie' => $idCategorie,
        ]);

        if ((int) $check->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE categorie SET libelle = :libelle WHERE id_categorie = :id_categorie'
        );
        $stmt->execute([
            'libelle'      => $nouveauLibelle,
            'id_categorie' => $idCategorie,
        ]);

        $this->logAction(
            $idCompte,
            'UPDATE',
            'categorie',
            $idCategorie,
            "Renommée en : {$nouveauLibelle}"
        );

        return true;
    }

    private function logAction(
        int $idCompte,
        string $action,
        string $entite,
        ?int $entiteId,
        string $details
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO audit_log (id_compte, action, entite, entite_id, details)
             VALUES (:id_compte, :action, :entite, :entite_id, :details)'
        );
        $stmt->execute([
            'id_compte' => $idCompte,
            'action'    => $action,
            'entite'    => $entite,
            'entite_id' => $entiteId,
            'details'   => $details,
        ]);
    }
}