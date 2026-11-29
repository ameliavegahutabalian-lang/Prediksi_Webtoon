<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Hitung jumlah dataset
$query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM dataset");
$data = mysqli_fetch_assoc($query);
$total = $data['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Preprocessing Dataset</title>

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

<div class="card-header bg-warning">

<h3>PREPROCESSING DATASET</h3>

</div>

<div class="card-body">

<div class="alert alert-info">

<b>Total Dataset :</b>

<?= $total ?> Data

</div>

<h5>Tahapan Preprocessing</h5>

<ul>

<li>Cleaning</li>

<li>Case Folding</li>

<li>Tokenizing</li>

<li>Stopword Removal</li>

<li>Stemming</li>

</ul>

<div class="progress mb-3">

<div
class="progress-bar progress-bar-striped progress-bar-animated"
style="width:0%;"
id="progressBar">

0%

</div>

</div>

<div id="status">

Belum diproses

</div>

<br>

<form action="proses_preprocessing.php" method="POST">

<button class="btn btn-success">

Mulai Preprocessing

</button>

<a href="dataset.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>