<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// ==========================
// PAGINATION
// ==========================
$batas= 10;

$halaman = ISSET($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$mulai = ($halaman - 1) * $batas;

// ==========================
// SEARCH
// ==========================

$cari = "";

if (isset($_GET['cari'])) {
    $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
}


if ($cari != "") {

    $queryJumlah = mysqli_query($koneksi,
        "SELECT * FROM dataset
        WHERE
        nama_pengguna LIKE '%$cari%'
        OR ulasan LIKE '%$cari%'");

    $totalData = mysqli_num_rows($queryJumlah);

    $query = mysqli_query($koneksi,
        "SELECT * FROM dataset
        WHERE
        nama_pengguna LIKE '%$cari%'
        OR ulasan LIKE '%$cari%'
        ORDER BY id DESC
        LIMIT $mulai,$batas");

} else {

    $queryJumlah = mysqli_query($koneksi,"SELECT * FROM dataset");

    $totalData = mysqli_num_rows($queryJumlah);

    $query = mysqli_query($koneksi,
        "SELECT * FROM dataset
        ORDER BY id DESC
        LIMIT $mulai,$batas");
}


$totalHalaman = ceil($totalData / $batas);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Dataset</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<span class="navbar-brand">

Prediksi Kepuasan Pengguna Webtoon

</span>

<a href="dashboard.php" class="btn btn-light">

Dashboard

</a>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4>DATASET</h4>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-6">

<form method="GET">

<div class="input-group">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari nama pengguna atau ulasan..."
value="<?= $cari ?>">

<button class="btn btn-primary">

Cari

</button>

</div>

</form>

</div>

<div class="col-md-6 text-end">

<a href="upload.php"
class="btn btn-success">

Upload Dataset

</a>

<a href="hapus_semua.php"
class="btn btn-danger"
onclick="return confirm('Hapus semua dataset?')">

Hapus Semua

</a>

<a href="preprocessing.php"
class="btn btn-warning">

Preprocessing

</a>

</div>

</div>

<div class="alert alert-info">

<b>Total Dataset :</b>

<?= $totalData ?>

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Nama Pengguna</th>

<th>Rating</th>

<th>Ulasan</th>

</tr>

</thead>

<tbody>

<?php

$no = $mulai + 1;

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['tanggal'] ?></td>

<td><?= $row['nama_pengguna'] ?></td>

<td class="text-center"><?= $row['rating'] ?></td>

<td><?= $row['ulasan'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<nav>

<ul class="pagination justify-content-center">

<?php

for($i=1;$i<=$totalHalaman;$i++){

?>

<li class="page-item <?= ($i==$halaman)?'active':''; ?>">

<a
class="page-link"
href="?halaman=<?= $i ?>&cari=<?= $cari ?>">

<?= $i ?>

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</div>

</div>

</body>

</html>