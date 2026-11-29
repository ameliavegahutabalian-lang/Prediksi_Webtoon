<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Prediksi Kepuasan Pengguna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.card{
    margin-top:40px;
}

textarea{
    resize:none;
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

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

PREDIKSI ULASAN BARU

</h3>

</div>

<div class="card-body">

<form action="proses_prediksi.php" method="POST">

<div class="mb-3">

<label class="form-label">

Masukkan Ulasan

</label>

<textarea
name="ulasan"
class="form-control"
rows="6"
required></textarea>

</div>

<button class="btn btn-success">

Prediksi

</button>

<a href="hasil_training.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>