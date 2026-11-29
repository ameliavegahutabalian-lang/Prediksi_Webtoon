<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Hitung jumlah data preprocessing
$query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM preprocessing");
$data = mysqli_fetch_assoc($query);

$total = $data['total'];

$training = floor($total * 0.8);
$testing = $total - $training;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Training Decision Tree</title>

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

<div class="card-header bg-primary text-white">

<h3>

TRAINING DECISION TREE

</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="250">

Jumlah Dataset

</th>

<td>

<?= $total ?>

</td>

</tr>

<tr>

<th>

Data Training (80%)

</th>

<td>

<?= $training ?>

</td>

</tr>

<tr>

<th>

Data Testing (20%)

</th>

<td>

<?= $testing ?>

</td>

</tr>

<tr>

<th>

Algoritma

</th>

<td>

Decision Tree

</td>

</tr>

</table>

<form action="proses_training.php" method="POST">

<button class="btn btn-success">

Mulai Training

</button>

<a href="hasil_tfidf.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>