<?php
declare(strict_types=1);
/** @var array $moisList */
/** @var int $idMois */
/** @var array $finances */
/** @var array $categories */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Volako — Salaire et Budgets</title>
</head>
<body>
	<h1>Salaire, objectif d'épargne et budgets</h1>

	<?php if (isset($_GET['ok'])): ?>
		<p style="color: green;">Enregistrement effectué avec succès.</p>
	<?php elseif (($_GET['err'] ?? '') === 'doublon'): ?>
		<p style="color: red;">Ce libellé de catégorie existe déjà.</p>
	<?php elseif (isset($_GET['err'])): ?>
		<p style="color: red;">Valeurs invalides : vérifiez les champs saisis.</p>
	<?php endif; ?>

	<!-- Sélecteur de mois -->
	<form method="GET" action="/mois">
		<label for="mois">Mois :</label>
		<select name="mois" id="mois" onchange="this.form.submit()">
			<?php foreach ($moisList as $m): ?>
				<option value="<?= (int) $m['id_mois'] ?>" <?= (int) $m['id_mois'] === $idMois ? 'selected' : '' ?>>
					<?= htmlspecialchars((string) $m['libelle'], ENT_QUOTES, 'UTF-8') ?>
				</option>
			<?php endforeach; ?>
		</select>
		<noscript><button type="submit">Afficher</button></noscript>
	</form>

	<hr>

	<!-- Salaire et objectif d'épargne -->
	<h2>Salaire et objectif d'épargne</h2>
	<p>Statut actuel de l'objectif : <strong><?= htmlspecialchars((string) $finances['statut_libelle'], ENT_QUOTES, 'UTF-8') ?></strong></p>

	<form method="POST" action="/mois">
		<input type="hidden" name="id_mois" value="<?= (int) $idMois ?>">

		<div>
			<label for="montant_salaire">Salaire du mois :</label>
			<input type="number" step="0.01" min="0" name="montant_salaire" id="montant_salaire"
				value="<?= htmlspecialchars((string) $finances['montant_salaire'], ENT_QUOTES, 'UTF-8') ?>" required>
		</div>

		<div>
			<label for="montant_epargne">Objectif d'épargne :</label>
			<input type="number" step="0.01" min="0" name="montant_epargne" id="montant_epargne"
				value="<?= htmlspecialchars((string) $finances['montant_epargne'], ENT_QUOTES, 'UTF-8') ?>" required>
		</div>

		<button type="submit">Enregistrer le mois</button>
	</form>

	<hr>

	<!-- Budgets par catégorie et renommage -->
	<h2>Catégories et budgets prévus</h2>
	<table border="1" cellpadding="6" cellspacing="0">
		<thead>
			<tr>
				<th>Renommer la catégorie</th>
				<th>Budget prévu</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($categories as $cat): ?>
				<tr>
					<td>
						<form method="POST" action="/categories/renommer">
							<input type="hidden" name="id_categorie" value="<?= (int) $cat['id_categorie'] ?>">
							<input type="text" name="libelle" maxlength="60"
								value="<?= htmlspecialchars((string) $cat['libelle'], ENT_QUOTES, 'UTF-8') ?>" required>
							<button type="submit">Renommer</button>
						</form>
					</td>
					<td>
						<form method="POST" action="/categories/budget">
							<input type="hidden" name="id_categorie" value="<?= (int) $cat['id_categorie'] ?>">
							<input type="number" step="0.01" min="0" name="budget_prevu"
								value="<?= htmlspecialchars((string) $cat['budget_prevu'], ENT_QUOTES, 'UTF-8') ?>" required>
							<button type="submit">Mettre à jour</button>
						</form>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<!-- Ajouter une nouvelle catégorie -->
	<h3>Ajouter une catégorie</h3>
	<form method="POST" action="/categories">
		<label for="libelle">Libellé :</label>
		<input type="text" name="libelle" id="libelle" placeholder="Ex : Transport" maxlength="60" required>

		<label for="budget_prevu">Budget prévu :</label>
		<input type="number" step="0.01" min="0" name="budget_prevu" id="budget_prevu" value="0" required>

		<button type="submit">Ajouter</button>
	</form>
</body>
</html>