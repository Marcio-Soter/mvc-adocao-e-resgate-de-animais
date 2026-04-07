<?php

namespace Marcio\Src\Models\Entities;

class User{

    private $nome;
    private $email;
    private $senha;
    private $tipo;

    public function __construct($nome, $email, $senha, $tipo){

        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->tipo = $tipo;

        // throw new \Exception('Not implemented');
    }

    public function getNome(){
        return $this->nome;
    }
    
    public function getEmail(){
        return $this->email;
    }

    public function getSenha(){
        return $this->senha;
    }
    public function getType(){
        return $this->tipo;
    }
}