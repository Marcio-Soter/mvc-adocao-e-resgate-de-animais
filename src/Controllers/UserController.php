<?php

namespace Marcio\Src\Controllers;

use Marcio\Src\Models\Repositories\UserRepository;
use Marcio\Src\Models\Entities\User;


class UserController{
    
    public function create(){
        require_once __DIR__ . "/../Views/cadastro.php";
    }

    public function index(){
        require_once __DIR__ . '/../Views/home.php';
    }
        
    public function store(){
         
        
        $nome = $_POST['nome'] ?? null;
        $email = $_POST['email'] ?? null;
        $senha = $_POST['senha'] ?? null;
        // $tipo = $_POST['tipo'] ?? 'user';

        $tipo = 'user'; // Uma forma de forçar cada cadastro como usuario.
        

        $senhaHash = password_hash($senha, PASSWORD_ARGON2I);

        $user = new User($nome, $email, $senhaHash, $tipo);

        $repo = new UserRepository();

        $salvou = $repo->salvar($user);

        if($salvou){
            // echo "Salvo no banco com Repositoy!";
            header("Location: /login");
            exit;

        } else {
            echo "Error";
        }
    }

    public function dashboard(){

        // var_dump($_SESSION);
        // die;

        if(!isset($_SESSION['usuario_id'])){
            // echo "Voce não esta logado!";
            header('Location: /login');
            exit;
            
        }

        if($_SESSION['usuario_tipo'] != 'admin'){
             $_SESSION['erro'] = "Essa área é exclusiva para administradores";
             header('Location: /');
             exit;
        
        }

        $repo = new UserRepository();
        $usuarios = $repo->listar();

        require_once __DIR__ . '/../Views/dashboard.php';
    }
    
    public function listar (){

        if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin'){
            require_once __DIR__ . '/../Views/erro.php';
            exit;
        }
    
        $repo = new UserRepository();
        $usuarios = $repo->listar();

        require_once __DIR__ . "/../Views/listar.php";   
    }

    public function autenticar(){
    // session_start();

    $email = $_POST['email'] ?? null;
    $senha = $_POST['senha'] ?? null;

    $repo = new UserRepository();
    $user = $repo->buscarPorEmail($email);
    
    // var_dump($user);
    // die;

    if($user && password_verify($senha, $user['senha'])){

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        $_SESSION['usuario_tipo'] = $user['tipo']; // adm

        if($_SESSION['usuario_tipo'] == 'admin'){
            header('Location: /dashboard');
        }else {
            header('Location: /');
            }
            exit;
            
        } else {
            echo "Email ou senha inválidos!";
        }
    }

public function showLogin(){
    require_once __DIR__ . "/../Views/login.php";

}

public function logout(){

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }
    
    $_SESSION = array();

    session_destroy();
    
    header('Location: /');
}

public function editar(){

    if($_SESSION['usuario_tipo'] != 'admin'){
        header('Location: /');
        exit;
    }

    $id = $_GET['id'] ?? null;
    $repo = new UserRepository();
    $usuario = $repo->buscarPorId($id);

    require_once __DIR__ . '/../Views/editar.php';
}

public function atualizar(){

     if($_SESSION['usuario_tipo'] != 'admin'){
        header('Location: /');
        exit;
    }

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $repo = new UserRepository();
    $repo->atualizar($id, $nome, $email);
    header('Location: /dashboard');
    exit;
}

public function deletar(){

    if($_SESSION['usuario_tipo'] != 'admin'){
        header('Location: /');
        exit;
    }

    $id = $_POST['id']?? null;

    $repo = new UserRepository();
    $repo->deletar($id);
    header('Location: /dashboard');
    exit;
}
public function sobre(){
    require_once __DIR__ . '/../Views/sobre.php';
}
    
}