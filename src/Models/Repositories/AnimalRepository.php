<?php

namespace Marcio\Src\Models\Repositories;

use Marcio\Src\Database\Connection;
use Marcio\Src\Models\Entities\Animal;

class AnimalRepository {

    public function salvar (Animal $animal){

        $pdo = (new Connection())->config();

        $sql = "INSERT INTO animal (especie, idade, sexo, descricao, adotado, foto) 
                VALUES (:especie, :idade,  :sexo,  :descricao, :adotado, :foto)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':especie', $animal->especie);
        $stmt->bindParam(':idade', $animal->idade);
        $stmt->bindParam(':sexo', $animal->sexo);
        $stmt->bindParam(':descricao', $animal->descricao);
        $stmt->bindParam(':adotado', $animal->adotado);
        $stmt->bindParam(':foto', $animal->foto);

        return $stmt->execute();

    }

    public function listar(){
        $pdo = (new Connection())->config();

        $sql = "SELECT * FROM animal";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll();
    }

    //======================================

    public function buscarPorId($id){

        $pdo = (new Connection())->config();

        $stmt = $pdo->prepare("SELECT * FROM animal WHERE id = ? ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function atualizar($id, $especie, $idade, $sexo, $descricao, $adotado){

        $pdo = (new Connection())->config();
        $sql = "UPDATE animal SET especie=?, idade=?, sexo=?, descricao=?, adotado=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([ $especie, $idade, $sexo, $descricao, $adotado, $id,]); 
    }

    public function deletar($id){

        $pdo = (new Connection())->config();
        $stmt = $pdo->prepare("DELETE FROM animal WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function marcarComoAdotado($id){

        $pdo = (new Connection())->config();

        $sql = "UPDATE animal SET adotado = 'sim' WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}
