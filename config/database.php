<?php
namespace Config;

class Database {

    private $host = "localhost";
    private $db = "inventaris_db";
    private $user = "root";
    private $pass = "";

    public function connect(){

        $conn = new \mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if($conn->connect_error){
            die("Koneksi gagal");
        }

        return $conn;
    }
}