<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\BudgetModel;
use flight\Engine;

class BudgetController
{
    public function __construct(private Engine $app) {}

    private function currentUserId(): int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
    }

    public function index(): void
    {
        $idCompte = $this->currentUserId();
        $idMois = isset($_GET['mois']) ? (int) $_GET['mois'] : (int) date('n');
        if ($idMois < 1 || $idMois > 12) {
            $idMois = (int) date('n');
        }

        $model = new BudgetModel($this->app->db());

        $this->app->render('budget/index', [
            'moisList'   => $model->getAllMois(),
            'idMois'     => $idMois,
            'finances'   => $model->getSalaireEtObjectif($idCompte, $idMois),
            'categories' => $model->getCategoriesAvecBudget($idCompte),
        ]);
    }

    public function saveMois(): void
    {
        $idCompte       = $this->currentUserId();
        $idMois         = (int) ($_POST['id_mois'] ?? date('n'));
        $montantSalaire = filter_var($_POST['montant_salaire'] ?? null, FILTER_VALIDATE_FLOAT);
        $montantEpargne = filter_var($_POST['montant_epargne'] ?? null, FILTER_VALIDATE_FLOAT);

        if (
            $idMois < 1 || $idMois > 12 ||
            $montantSalaire === false || $montantSalaire < 0 ||
            $montantEpargne === false || $montantEpargne < 0
        ) {
            $this->app->redirect('/mois?mois=' . $idMois . '&err=1');
            return;
        }

        $model = new BudgetModel($this->app->db());
        $model->saveSalaireEtObjectif($idCompte, $idMois, $montantSalaire, $montantEpargne);

        $this->app->redirect('/mois?mois=' . $idMois . '&ok=1');
    }

    public function createCategorie(): void
    {
        $idCompte    = $this->currentUserId();
        $libelle     = trim((string) ($_POST['libelle'] ?? ''));
        $budgetPrevu = filter_var($_POST['budget_prevu'] ?? 0, FILTER_VALIDATE_FLOAT);

        if ($libelle === '' || mb_strlen($libelle) > 60 || $budgetPrevu === false || $budgetPrevu < 0) {
            $this->app->redirect('/categories?err=1');
            return;
        }

        $model = new BudgetModel($this->app->db());
        $model->createCategorieAvecBudget($idCompte, $libelle, $budgetPrevu);

        $this->app->redirect('/categories?ok=1');
    }

    public function saveCategorie(): void
    {
        $idCompte    = $this->currentUserId();
        $idCategorie = (int) ($_POST['id_categorie'] ?? 0);
        $budgetPrevu = filter_var($_POST['budget_prevu'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($idCategorie <= 0 || $budgetPrevu === false || $budgetPrevu < 0) {
            $this->app->redirect('/categories?err=1');
            return;
        }

        $model = new BudgetModel($this->app->db());
        $model->saveBudgetCategorie($idCompte, $idCategorie, $budgetPrevu);

        $this->app->redirect('/categories?ok=1');
    }

    public function renameCategorie(): void
    {
        $idCompte       = $this->currentUserId();
        $idCategorie    = (int) ($_POST['id_categorie'] ?? 0);
        $nouveauLibelle = trim((string) ($_POST['libelle'] ?? ''));

        if ($idCategorie <= 0 || $nouveauLibelle === '' || mb_strlen($nouveauLibelle) > 60) {
            $this->app->redirect('/categories?err=1');
            return;
        }

        $model = new BudgetModel($this->app->db());
        $ok = $model->renameCategorie($idCompte, $idCategorie, $nouveauLibelle);

        $this->app->redirect('/categories?' . ($ok ? 'ok=1' : 'err=doublon'));
    }
}