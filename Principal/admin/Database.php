<?php

class Database{
    private $host = "localhost";
    private $dbname = "bd";
    private $user = "root";
    private $pass = "peba";
    private $conn;

    public function connect(){
        try{
            $this->conn = new PDO(
                "mysql: host={$this->host}; dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e){
            die("Error de conexion: ".$e->getMessage());
        }
    }
}

?>