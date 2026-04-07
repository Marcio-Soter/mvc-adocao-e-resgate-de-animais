<?php

namespace Marcio\Src\Models\Repositories;

use Marcio\Src\Database\Connection;
use Marcio\Src\Models\Entities\User;
use PDO;

class UserRepository{

    public function salvar ( User $user ){

        $conn = new Connection();
        $pdo = $conn->config();

        $sql = "INSERT INTO usuario (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nome', $user->getNome());
        $stmt->bindParam(':email', $user->getEmail());
        $stmt->bindParam(':senha', $user->getSenha());
        $stmt->bindParam(':tipo', $user->getType());

        return $stmt->execute();
    }

    public function buscarPorEmail($email){
        $conn = new Connection();
        $pdo = $conn->config();

        $sql = "SELECT * FROM usuario WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

    return $stmt->fetch(\PDO::FETCH_ASSOC);
}

    public function listar (){
        $conn = new Connection();
        $pdo = $conn->config();

        $sql = 'SELECT * FROM usuario';
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id){
        $pdo = (new Connection())->config();

        $sql = "SELECT * FROM usuario WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $email){
        
        $pdo = (new Connection())->config();

        $sql = "UPDATE usuario SET nome = :nome,  email = :email WHERE  id = :id ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id',$id);  
        $stmt->bindParam(':nome',$nome);  
        $stmt->bindParam(':email',$email);  

        return $stmt->execute();
    }

    public function deletar($id){
        $pdo = (new Connection())->config();

        $sql = "DELETE FROM usuario WHERE id = :id ";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
   
}
