<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit;
}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Menu Report</title>

<link rel="stylesheet" href="css/report_menu.css">

</head>

<body>

<div class="container">

<div class="header">

<h1>Report</h1>

<a href="dashboard.php" class="btn-dashboard">

Dashboard

</a>

</div>

<h2>

Laporan Hasil Prediksi Rating dan Ulasan

</h2>

<div class="grid">

<div class="card">

<h3>

📑 Report TF-IDF

</h3>

<p>

Menampilkan hasil
Transformasi TF-IDF.

</p>

<a
href="report_tfidf.php"
class="btn">

Lihat Detail

</a>

</div>

<div class="card">

<h3>

🌳 Report Training

</h3>

<p>

Menampilkan hasil
Training Decision Tree.

</p>

<a
href="report_training.php"
class="btn">

Lihat Detail

</a>

</div>

<div class="card">

<h3>

🤖 Report Prediksi

</h3>

<p>

Menampilkan hasil
Prediksi Sentimen.

</p>

<a
href="report_prediksi.php"
class="btn">

Lihat Detail

</a>

</div>

<div class="card">

<h3>

📈 Report Pengujian Model

</h3>

<p>

Menampilkan hasil
Evaluasi Model.

</p>

<a
href="report_pengujian.php"
class="btn">

Lihat Detail

</a>

</div>

<div class="card summary">

<h3>

📋 Ringkasan Keseluruhan

</h3>

<p>

Menampilkan seluruh
hasil analisis sistem.

</p>

<a
href="report_ringkasan.php"
class="btn">

Lihat Detail

</a>

</div>

</div>

</div>

</body>

</html>