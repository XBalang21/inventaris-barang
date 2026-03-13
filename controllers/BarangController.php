<?php
namespace Controllers;

use Config\Database;

class BarangController {

    private $conn;

    public function __construct(){

        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll(){

        $data = [];
        $query = $this->conn->query("SELECT * FROM barang");

        while($row = $query->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }

    public function tambah($nama,$kategori,$stok,$harga){

        $this->conn->query("
            INSERT INTO barang 
            VALUES(null,'$nama','$kategori','$stok','$harga')
        ");
    }

    public function getById($id){

        $query = $this->conn->query("
            SELECT * FROM barang WHERE id=$id
        ");

        return $query->fetch_assoc();
    }

    public function update($id,$nama,$kategori,$stok,$harga){

        $this->conn->query("
            UPDATE barang SET
            nama_barang='$nama',
            kategori='$kategori',
            stok='$stok',
            harga='$harga'
            WHERE id=$id
        ");
    }

    public function delete($id){

        $this->conn->query("DELETE FROM barang WHERE id=$id");
    }

}