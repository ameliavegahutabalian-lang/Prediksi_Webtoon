<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

$query = mysqli_query($koneksi,"
SELECT *
FROM model
ORDER BY id DESC
LIMIT 1
");

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Hasil Training</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.card{
    margin-top:40px;
}

th{
    width:250px;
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

<div class="card-header bg-success text-white">

<h3>

HASIL PENGUJIAN MODEL DECISION TREE

</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>Accuracy</th>

<td>

<?= round($data['accuracy']*100,2); ?> %

</td>

</tr>

<tr>

<th>Precision</th>

<td>

<?= round($data['precision_score']*100,2); ?> %

</td>

</tr>

<tr>

<th>Recall</th>

<td>

<?= round($data['recall_score']*100,2); ?> %

</td>

</tr>

<tr>

<th>F1 Score</th>

<td>

<?= round($data['f1_score']*100,2); ?> %

</td>

</tr>

<tr>

<th>Algoritma</th>

<td>

Decision Tree

</td>

</tr>

</table>
   <hr>

<h4 class="mt-4 mb-3">Confusion Matrix</h4>

<table class="table table-bordered text-center">

    <thead class="table-dark">
        <tr>
            <th rowspan="2">Actual</th>
            <th colspan="2">Prediksi</th>
        </tr>

        <tr>
            <th>Puas</th>
            <th>Tidak Puas</th>
        </tr>
    </thead>

    <tbody>

        <tr>
        
            <th>Puas</th>
            <td><?= $data['tn']; ?></td>
            <td><?= $data['fp']; ?></td>
        </tr>

        <tr>
            <th>Tidak Puas</th>
            <td><?= $data['fn']; ?></td>
            <td><?= $data['tp']; ?></td>
        </tr>

    </tbody>

</table>

<a href="prediksi.php" class="btn btn-primary">

Lanjut Prediksi

</a>

<a href="training.php" class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</body>

</html>