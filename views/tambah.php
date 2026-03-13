<!DOCTYPE html>
<html>
<head>

<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Tambah Barang</h3>

<form action="../proses.php" method="POST">

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Barang">

<input type="text" name="kategori" class="form-control mb-2" placeholder="Kategori">

<input type="number" name="stok" class="form-control mb-2" placeholder="Stok">

<input type="number" name="harga" class="form-control mb-2" placeholder="Harga">

<button class="btn btn-success" name="tambah">
Simpan
</button>

</form>

</div>

</body>
</html>