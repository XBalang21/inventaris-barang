<?php

require_once "../config/database.php";
require_once "../controllers/BarangController.php";

use Controllers\BarangController;

$id = $_GET['id'];

$barang = new BarangController();
$data = $barang->getById($id);

?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Edit Barang</h3>

<form action="../proses.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id'] ?>">

<input type="text" name="nama" value="<?= $data['nama_barang'] ?>" class="form-control mb-2">

<input type="text" name="kategori" value="<?= $data['kategori'] ?>" class="form-control mb-2">

<input type="number" name="stok" value="<?= $data['stok'] ?>" class="form-control mb-2">

<input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control mb-2">

<button class="btn btn-primary" name="update">
Update
</button>

</form>

</div>

</body>
</html>