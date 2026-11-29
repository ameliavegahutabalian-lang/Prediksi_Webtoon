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
AMBIL HASIL PENGUJIAN TERBARU
====================================*/

$model = mysqli_query($koneksi,"
SELECT *
FROM model
ORDER BY id DESC
LIMIT 1
");

$m = mysqli_fetch_assoc($model);

/*====================================
JUMLAH DATA TESTING
====================================*/

$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM dataset
"));

$dataTesting = $total['jumlah'] - floor($total['jumlah'] * 0.8);

?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Report Pengujian</title>

<link rel="stylesheet" href="css/report_detail.css">

</head>

<body>

<div class="container">

<h1>📊 Report Pengujian Model</h1>

<p style="text-align:center;color:#666;">
Laporan hasil pengujian model klasifikasi menggunakan
algoritma Decision Tree dengan pembobotan TF-IDF.
</p>

<p class="tanggal">
Tanggal Cetak :
<?= tanggalIndonesia(date('Y-m-d')); ?>
</p>

<hr>

<div class="card">

<h2>Informasi Pengujian</h2>

<table class="table-report">

<tr>
<td>Algoritma</td>
<td>Decision Tree</td>
</tr>

<tr>
<td>Pembobotan</td>
<td>TF-IDF</td>
</tr>

<tr>
<td>Jumlah Data Testing</td>
<td><?= $dataTesting; ?></td>
</tr>

<tr>
<td>Accuracy</td>
<td><?= round($m['accuracy']*100,2); ?> %</td>
</tr>

<tr>
<td>Precision</td>
<td><?= round($m['precision_score']*100,2); ?> %</td>
</tr>

<tr>
<td>Recall</td>
<td><?= round($m['recall_score']*100,2); ?> %</td>
</tr>

<tr>
<td>F1 Score</td>
<td><?= round($m['f1_score']*100,2); ?> %</td>
</tr>

<tr>
<td>Status</td>
<td style="color:green;"><b>Berhasil</b></td>
</tr>

</table>

</div>

<div class="card">

<h2>Confusion Matrix</h2>

<table class="table-report">

<tr>

<th rowspan="2">Actual</th>

<th colspan="2">Prediksi</th>

</tr>

<tr>

<th>Puas</th>

<th>Tidak Puas</th>

</tr>

<tr>

<td><b>Puas</b></td>

<td><?= $m['tn']; ?></td>

<td><?= $m['fp']; ?></td>

</tr>

<tr>

<td><b>Tidak Puas</b></td>

<td><?= $m['fn']; ?></td>

<td><?= $m['tp']; ?></td>

</tr>

</table>

</div>

<div class="card">

<h2>Ringkasan Evaluasi</h2>

<table class="table-report">

<tr>
<td>Accuracy</td>
<td><?= round($m['accuracy']*100,2); ?> %</td>
</tr>

<tr>
<td>Precision</td>
<td><?= round($m['precision_score']*100,2); ?> %</td>
</tr>

<tr>
<td>Recall</td>
<td><?= round($m['recall_score']*100,2); ?> %</td>
</tr>

<tr>
<td>F1 Score</td>
<td><?= round($m['f1_score']*100,2); ?> %</td>
</tr>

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

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script src="js/download_pdf.js"></script>

</body>

</html>