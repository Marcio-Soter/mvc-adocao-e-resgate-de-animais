<?php

namespace Marcio\Src\Models\Entities;

class Animal {

    public $id;
    public $especie;
    public $idade;
    public $sexo;
    public $descricao;
    public $adotado;
    public $foto;

    public function __construct($especie, $idade, $sexo, $descricao, $adotado, $foto){
        $this->especie = $especie;
        $this->idade = $idade;
        $this->sexo = $sexo;
        $this->descricao = $descricao;
        $this->adotado = $adotado;
        $this->foto = $foto;

    }
}