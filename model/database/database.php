<?php

class Database{
    private ?PDO $connection =null;

    public function getPDO(){
        try{
            $this->connection=new PDO("mysql:host=localhost;dbname=contact_mvs","root","",
        [PDO::ATTR_ERRMODE =>PDO::ERRMODE_EXCEPTION]);
        return $this->connection;
        }catch(PDOException $e){
            echo "error" .$e->getMessage();
        }
    }
} 