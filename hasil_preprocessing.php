<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Mengambil hasil preprocessing dan data asli
$query = mysqli_query($koneksi, "
SELECT
    preprocessing.id,
    dataset.nama_pengguna,
    dataset.ulasan,
    preprocessing.cleaning,
    preprocessing.casefolding,
    preprocessing.tokenizing,
    preprocessing.stopword,
    preprocessing.stemming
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

<title>Hasil Preprocessing</title>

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

<div class="card-header bg-warning">

<h3 class="mb-0">

Hasil Preprocessing

</h3>

</div>

<div class="card-body">

<div class="mb-3">

<a href="dataset.php" class="btn btn-secondary">

Kembali ke Dataset

</a>

<a href="proses_labeling.php" class="btn btn-success">
    Lanjut Pelabelan Sentimen
</a>]

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Nama Pengguna</th>

<th>Ulasan Asli</th>

<th>Cleaning</th>

<th>Case Folding</th>

<th>Tokenizing</th>

<th>Stopword</th>

<th>Stemming</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama_pengguna']); ?></td>

<td><?= htmlspecialchars($row['ulasan']); ?></td>

<td><?= htmlspecialchars($row['cleaning']); ?></td>

<td><?= htmlspecialchars($row['casefolding']); ?></td>

<td><?= htmlspecialchars($row['tokenizing']); ?></td>

<td><?= htmlspecialchars($row['stopword']); ?></td>

<td><?= htmlspecialchars($row['stemming']); ?></td>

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