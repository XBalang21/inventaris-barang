<?php

require_once "config/database.php";
require_once "controllers/BarangController.php";

use Controllers\BarangController;

$barang = new BarangController();

if(isset($_POST['tambah'])){

$barang->tambah(
$_POST['nama'],
$_POST['kategori'],
$_POST['stok'],
$_POST['harga']
);

header("Location:index.php");

}

if(isset($_POST['update'])){

$barang->update(
$_POST['id'],
$_POST['nama'],
$_POST['kategori'],
$_POST['stok'],
$_POST['harga']
);

header("Location:index.php");

}

if(isset($_GET['hapus'])){

$barang->delete($_GET['hapus']);

header("Location:index.php");

}