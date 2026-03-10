<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/database.php';

use Bramus\Router\Router;
use App\Models\CatModel;
use App\Controllers\CatController;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$db = getConnection();

$catModel = new CatModel($db);
$catController = new CatController($catModel);

$router = new Router();
$router->setBasePath('/sia-lab7');

$router->mount('/cats', function() use ($router, $catController) {
    
    $router->get('/', function() use ($catController) {
        $catController->index();
    });

    $router->get('/(\d+)', function($id) use ($catController) {
        $catController->show($id);
    });

    $router->post('/', function() use ($catController) {
        $catController->store();
    });

    $router->put('/(\d+)', function($id) use ($catController) {
        $catController->update($id);
    });

    $router->delete('/(\d+)', function($id) use ($catController) {
        $catController->destroy($id);
    });
});

$router->run();
