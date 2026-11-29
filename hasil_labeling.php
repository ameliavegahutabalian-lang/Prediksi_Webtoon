<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

$query = mysqli_query($koneksi, "
SELECT
    preprocessing.id,
    dataset.nama_pengguna,
    dataset.ulasan,
    dataset.rating,
    preprocessing.label
FROM preprocessing
JOIN dataset
ON preprocessing.dataset_id = dataset.id
ORDER BY preprocessing.id ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Hasil Pelabelan Sentimen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

table{
    font-size:13px;
}

td{
    vertical-align:top;
}

</style>

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">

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

<h3 class="mb-0">

Hasil Pelabelan Sentimen

</h3>

</div>

<div class="card-body">

<div class="mb-3">

<a href="hasil_preprocessing.php" class="btn btn-secondary">

Kembali

</a>

<a href="tfidf.php" class="btn btn-primary">

Lanjut TF-IDF

</a>

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Nama Pengguna</th>

<th>Rating</th>

<th>Ulasan</th>

<th>Label Sentimen</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama_pengguna']); ?></td>

<td><?= $row['rating']; ?></td>

<td><?= htmlspecialchars($row['ulasan']); ?></td>

<td>

<?php
if($row['label']=="Puas"){
    echo "<span class='badge bg-success'>Puas</span>";
}else{
    echo "<span class='badge bg-danger'>Tidak Puas</span>";
}
?>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>

</html>