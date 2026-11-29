<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Mengambil hasil prediksi terakhir
$query = mysqli_query($koneksi,"
SELECT *
FROM prediksi
ORDER BY id DESC
LIMIT 1
");

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Hasil Prediksi</title>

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

<div class="card-header bg-success text-white">

<h3>

HASIL PREDIKSI

</h3>

</div>

<div class="card-body">

<label class="form-label">

Ulasan

</label>

<textarea
class="form-control mb-3"
rows="6"
readonly><?= htmlspecialchars($data['ulasan']); ?></textarea>

<label class="form-label">

Hasil Prediksi

</label>

<?php

if (trim(strtolower($data['hasil'])) == "positif") {

    echo "<div class='alert alert-success fs-4 text-center'>
            <b>PUAS 😊</b>
          </div>";

} else {

    echo "<div class='alert alert-danger fs-4 text-center'>
            <b>TIDAK PUAS 😞</b>
          </div>";

}

?>

<div class="mt-3">

<a href="prediksi.php"
class="btn btn-primary">

Prediksi Lagi

</a>

<a href="dashboard.php"
class="btn btn-secondary">

Dashboard

</a>

</div>

</div>

</div>

</div>

</body>

</html>