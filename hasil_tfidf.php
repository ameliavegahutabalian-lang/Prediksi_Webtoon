<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Mengambil data hasil TF-IDF
$query = mysqli_query($koneksi, "
SELECT
    preprocessing.dataset_id,
    dataset.nama_pengguna,
    dataset.ulasan,
    preprocessing.label,
    preprocessing.stemming,
    tfidf.hasil
FROM preprocessing
JOIN dataset
ON preprocessing.dataset_id = dataset.id
JOIN tfidf
ON preprocessing.dataset_id = tfidf.dataset_id
ORDER BY preprocessing.dataset_id ASC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Hasil TF-IDF</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

table{
    font-size:13px;
}

td{
    vertical-align:top;
}

pre{
    margin:0;
    white-space:pre-wrap;
    word-break:break-word;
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

<div class="card-header bg-success text-white">

<h3 class="mb-0">

HASIL TF-IDF

</h3>

</div>

<div class="card-body">

<div class="mb-3">

<a href="tfidf.php" class="btn btn-secondary">

Kembali

</a>

<a href="training.php" class="btn btn-primary">

Lanjut Training Decision Tree

</a>

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Nama Pengguna</th>

<th>Ulasan</th>

<th>Label</th>

<th>Hasil Stemming</th>

<th>Bobot TF-IDF</th>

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

<td>

<?php

if($row['label']=="Puas"){

    echo "<span class='badge bg-success'>Puas</span>";

}else{

    echo "<span class='badge bg-danger'>Tidak Puas</span>";

}

?>

</td>

<td>

<?= htmlspecialchars($row['stemming']); ?>

</td>

<td>

<pre><?= htmlspecialchars($row['hasil']); ?></pre>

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