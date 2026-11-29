<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Pelabelan Sentimen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Pelabelan Sentimen</h3>

</div>

<div class="card-body">

<p>

Tahap ini akan memberikan label sentimen berdasarkan rating.

</p>

<table class="table table-bordered">

<tr>

<th>Rating</th>

<th>Label</th>

</tr>

<tr>

<td>1</td>

<td>Negatif</td>

</tr>

<tr>

<td>2</td>

<td>Negatif</td>

</tr>

<tr>

<td>3</td>

<td>Negatif</td>

</tr>

<tr>

<td>4</td>

<td>Positif</td>

</tr>

<tr>

<td>5</td>

<td>Positif</td>

</tr>

</table>

<form action="proses_labeling.php" method="POST">

<button class="btn btn-success">

Mulai Pelabelan

</button>

<a href="hasil_preprocessing.php"

class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>