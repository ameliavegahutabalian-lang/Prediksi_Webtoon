<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

$query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM preprocessing");
$data = mysqli_fetch_assoc($query);
$total = $data['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>TF-IDF</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.progress{
    height:30px;
}

.progress-bar{
    font-size:16px;
}

</style>

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>PEMBOBOTAN TF-IDF</h3>

</div>

<div class="card-body">

<div class="alert alert-info">

<b>Total Data :</b>

<?= $total ?> Data

</div>

<h5>Tahapan</h5>

<ul>

<li>Mengambil hasil stemming</li>

<li>Menghitung TF</li>

<li>Menghitung IDF</li>

<li>Menghasilkan Bobot TF-IDF</li>

<li>Menyimpan ke Database</li>

</ul>

<form action="proses_tfidf.php" method="POST">

<button class="btn btn-success">

Mulai TF-IDF

</button>

<a href="hasil_labeling.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>