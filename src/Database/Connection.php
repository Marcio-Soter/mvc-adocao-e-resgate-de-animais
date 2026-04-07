<?php


namespace Marcio\Src\Database;

class Connection {
    
    public function config(){
        try {
            $pdo = new \PDO("mysql:host=" . DB_HOST. ";dbname=".DB_NAME, DB_USER, DB_PASS);
            // echo "CONECTADO!";
            return $pdo;

        } catch (\PDOException $e) {
            echo "Erro!" . $e->getMessage();
        }
    }
}