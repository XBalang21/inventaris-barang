<?php

require_once "config/database.php";
require_once "controllers/BarangController.php";

use Controllers\BarangController;

$barang = new BarangController();
$data = $barang->getAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>Inventaris Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include "views/navbar.php"; ?>

<div class="container mt-4">

<a href="views/tambah.php" class="btn btn-primary mb-3">
Tambah Barang
</a>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Stok</th>
<th>Harga</th>
<th>Aksi</th>
</tr>

<?php

$no=1;

foreach($data as $row){

?>

<tr>

<td><?= $no++ ?></td>
<td><?= $row['nama_barang'] ?></td>
<td><?= $row['kategori'] ?></td>
<td><?= $row['stok'] ?></td>
<td><?= $row['harga'] ?></td>

<td>

<a href="views/edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="proses.php?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>