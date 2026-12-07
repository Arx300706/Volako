<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;


use app\controllers\BudgetController;
/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->render('welcome', [ 'message' => 'You are gonna do great things!' ]);
	});

	$router->get('/accueil', function() use ($app) {
		$app->render('accueil', [ 'message' => 'Premiere route ok' ]);
	});

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});

	$router->get('/test-db', function() use ($app) {
		$db = $app->db();
		$fk = $db->query('PRAGMA foreign_keys;')->fetchColumn();
		$mois = $db->query('SELECT COUNT(*) FROM mois;')->fetchColumn();

		$app->json([
			'connexion' => 'OK',
			'foreign_keys' => (int) $fk,
			'nombre_mois' => (int) $mois,
		]);
	});

	$router->get('/mois', [ BudgetController::class, 'index' ]);
	$router->post('/mois', [ BudgetController::class, 'saveMois' ]);

	$router->get('/categories', [ BudgetController::class, 'index' ]);
	$router->post('/categories', [ BudgetController::class, 'createCategorie' ]);
	$router->post('/categories/budget', [ BudgetController::class, 'saveCategorie' ]);
	$router->post('/categories/renommer', [ BudgetController::class, 'renameCategorie' ]);
	
}, [ SecurityHeadersMiddleware::class ]);