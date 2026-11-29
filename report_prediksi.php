<?php
session_start();
include "config/koneksi.php";

function tanggalIndonesia($tanggal){
    $bulan = [
        1 => "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    ];

    $pecah = explode("-", date("Y-m-d", strtotime($tanggal)));

    return "Jakarta, ".$pecah[2]." ".$bulan[(int)$pecah[1]]." ".$pecah[0];
}

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit;
}
/*====================================
AMBIL DATA PREDIKSI
====================================*/

$data = mysqli_query($koneksi,"
SELECT *
FROM prediksi
ORDER BY id DESC
");

$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM prediksi
"));
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Report Prediksi</title>

<link rel="stylesheet" href="css/report_detail.css">

</head>

<body>

<div class="container">

<h1>🔍 Report Hasil Prediksi</h1>

<p style="text-align:center;color:#666;">

Report ini menampilkan riwayat hasil prediksi kepuasan pengguna
Aplikasi Webtoon menggunakan algoritma Decision Tree.

</p>

<p class="tanggal">
Tanggal Cetak :
<?= tanggalIndonesia(date('Y-m-d')); ?>
</p>

<hr>

<div class="card">

<h2>Informasi Prediksi</h2>

<table class="table-report">

<tr>
    <td>Tanggal Cetak</td>
    <td><?= tanggalIndonesia(date('Y-m-d')); ?></td>
</tr>

<tr>

<td>Total Prediksi</td>

<td><?= $total['jumlah']; ?></td>

</tr>

<tr>

<td>Metode</td>

<td>Decision Tree</td>

</tr>

<tr>

<td>Pembobotan</td>

<td>TF-IDF</td>

</tr>

<tr>

<td>Status</td>

<td style="color:green;"><b>Berhasil</b></td>

</tr>

</table>

</div>

<div class="card">

<h2>Riwayat Prediksi</h2>

<table class="table-report">

<thead>

<tr>

<th>No</th>

<th>Ulasan</th>

<th>Hasil Prediksi</th>

<th>Tanggal</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($data) > 0){

    $no = 1;

    while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['ulasan']; ?></td>

<td>

<?php

if($row['hasil']=="Puas"){

    echo "<span style='color:green;font-weight:bold;'>Puas</span>";

}else{

    echo "<span style='color:red;font-weight:bold;'>Tidak Puas</span>";

}

?>

</td>

<td><?= $row['created_at']; ?></td>

</tr>

<?php

    }

}else{

?>

<tr>

<td colspan="4" style="text-align:center;">

Belum ada data prediksi.

</td>

</tr>

<?php

}

?>

<</tbody>

</table>

</div>

<div class="button-group">

<div id="no-print" class="button-group">

    <a href="report.php" class="btn">
        ⬅ Kembali
    </a>

    <button
        onclick="window.open('report_prediksi_print.php','_blank')"
        class="btn">

        📄 Cetak / Simpan PDF

    </button>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script src="js/download_pdf.js"></script>

</body>

</html>