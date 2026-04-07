<?php

namespace Marcio\Src\Controllers;

use Marcio\Src\Models\Repositories\AnimalRepository;
use Marcio\Src\Models\Entities\Animal;

class AnimalController{

    public function create(){
        require_once __DIR__ . '/../Views/animal/create.php';
    }

    public function store(){

        $fotoNome = null;

        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

        $fotoNome = uniqid() . '_' . $_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            __DIR__ . '/../../public/uploads/' . $fotoNome
        );
    }

        $especie = $_POST['especie'];
        $idade = $_POST['idade'];
        $sexo = $_POST['sexo'];
        $descricao = $_POST['descricao'];
        // $adotado = $_POST['adotado'];
        $adotado = 'nao' ;

        

        //Usando a entidade aqui:
        $animal = new Animal($especie, $idade, $sexo, $descricao, $adotado, $fotoNome);
        $repo = new AnimalRepository();
        $repo->salvar($animal);

        header('Location: /animal/listar');
        exit;
    }

    public function listar(){
        $repo = new AnimalRepository();
        $animais = $repo->listar();

        require_once __DIR__ . '/../Views/animal/listar.php';
    }
    public function editar(){

        $id = $_GET['id'];
        $repo = new AnimalRepository();
        $animal = $repo->buscarPorId($id);

        require_once __DIR__ . '/../Views/animal/editar.php';

    }
     public function atualizar(){

        
        $id = $_POST['id'];
        $especie = $_POST['especie'];
        $idade = $_POST['idade'];
        $sexo = $_POST['sexo'];
        $descricao = $_POST['descricao'];
        $adotado = $_POST['adotado'];

        $repo = new AnimalRepository();
        $repo->atualizar($id, $especie, $idade, $sexo, $descricao, $adotado);

        header('Location: /animal/listar');
        exit;
    }
     public function deletar(){
        
        $id =$_POST['id'];

        $repo = new AnimalRepository();
        $repo->deletar($id);

        header('Location: /animal/listar');
    }

    public function adotar(){
        
        $id = $_POST['id'] ?? null;

        if($id){
            header('Location: /animal/listar');
            exit;
        }

        $repo = new AnimalRepository();
        $repo->marcarComoAdotado($id);

        header('Location: /animal/listar');
        exit;
    }
}