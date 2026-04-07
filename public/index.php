<?php

session_start();

 require_once __DIR__ . "/../config.php";
 require_once __DIR__ . "/../vendor/autoload.php";
 // require_once "../routes/Router.php";

 use Marcio\Src\Database\Connection;
 use Marcio\Src\Routes\Router;
 use Marcio\Src\Controllers\UserController;
 use Marcio\Src\Controllers\AnimalController;
 
//Cadastro de usuarios:
 Router::get('/usuario/create', UserController::class, 'create');
 Router::post('/usuario', UserController::class, 'store');
 Router::get('/usuario/listar', UserController::class, 'listar');

 //Login de usuarios:
 Router::get('/login', UserController::class, 'showLogin');
 Router::post('/login', UserController::class, 'autenticar');

 //Permissaõ do Admin:
 Router::get('/dashboard', UserController::class, 'dashboard');

 Router::get('/logout', UserController::class, 'logout');

 //Rota para a pagina principal "home"
 Router::get('/', UserController::class, 'index');

 Router::get('/usuario/editar', UserController::class, 'editar');
 Router::post('/usuario/atualizar', UserController::class, 'atualizar');
 Router::post('/usuario/deletar', UserController::class, 'deletar');

 //Animais:
Router::get('/animal/create', AnimalController::class, 'create');
Router::post('/animal/store', AnimalController::class, 'store');
Router::get('/animal/listar', AnimalController::class, 'listar');

Router::get('/animal/editar', AnimalController::class, 'editar');
Router::post('/animal/atualizar', AnimalController::class, 'atualizar');
Router::post('/animal/deletar', AnimalController::class, 'deletar');


Router::post('/animal/adotar', AnimalController::class, 'adotar');

//sobre nós
Router::get('/sobre', UserController::class, 'sobre');




 Router::run();


 