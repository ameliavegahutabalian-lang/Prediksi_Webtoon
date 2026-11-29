<?php
session_start();
include "config/koneksi.php";

function tanggalIndonesia($tanggal){
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $pecah = explode('-', date('Y-m-d', strtotime($tanggal)));

    return "Jakarta, "
        . sprintf("%02d", (int)$pecah[2])
        . " "
        . $bulan[(int)$pecah[1]]
        . " "
        . $pecah[0];
}

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit;
}

$dataset = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) jumlah FROM dataset"));
$preprocessing = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) jumlah FROM preprocessing"));
$tfidf = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) jumlah FROM tfidf"));
$prediksi = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) jumlah FROM prediksi"));

$model = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT *
FROM model
ORDER BY id DESC
LIMIT 1
"));

/*=====================
DATA PIE CHART
=====================*/

$chart = mysqli_query($koneksi,"
SELECT hasil, COUNT(*) AS jumlah
FROM prediksi
GROUP BY hasil
");

$label = [];
$dataChart = [];

while($r = mysqli_fetch_assoc($chart)){
    $label[] = $r['hasil'];
    $dataChart[] = $r['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Report Ringkasan</title>

<link rel="stylesheet" href="css/report_detail.css">

</head>

<body>

<div class="container">

<h1>📋 Report Ringkasan Keseluruhan</h1>

<p class="tanggal">
    Tanggal Cetak : <?= tanggalIndonesia(date('Y-m-d')); ?>
</p>

<hr>

<div class="card">

<h2>Informasi Dataset</h2>

<table class="table-report">

<tr>
<td>Total Dataset</td>
<td><?= $dataset['jumlah']; ?></td>
</tr>

<tr>
<td>Data Preprocessing</td>
<td><?= $preprocessing['jumlah']; ?></td>
</tr>

<tr>
<td>Data TF-IDF</td>
<td><?= $tfidf['jumlah']; ?></td>
</tr>

<tr>
<td>Total Prediksi</td>
<td><?= $prediksi['jumlah']; ?></td>
</tr>

</table>

</div>

<div class="row-report">

<div class="card left-card">

<h2>Hasil Pengujian Model</h2>

<table class="table-report">

<tr>
<td>Accuracy</td>
<td><?= round($model['accuracy']*100,2); ?> %</td>
</tr>

<tr>
<td>Precision</td>
<td><?= round($model['precision_score']*100,2); ?> %</td>
</tr>

<tr>
<td>Recall</td>
<td><?= round($model['recall_score']*100,2); ?> %</td>
</tr>

<tr>
<td>F1 Score</td>
<td><?= round($model['f1_score']*100,2); ?> %</td>
</tr>

<tr>
<td>Jumlah Node</td>
<td><?= $model['jumlah_node']; ?></td>
</tr>

<tr>
<td>Kedalaman Tree</td>
<td><?= $model['kedalaman']; ?></td>
</tr>

<tr>
<td>Jumlah Leaf</td>
<td><?= $model['jumlah_leaf']; ?></td>
</tr>

</table>

</div>

<div class="card right-card">

<h2>Distribusi Sentimen</h2>

<div class="chart-container">

<canvas id="pieChart"></canvas>

</div>

</div>

</div>

<div class="card">

<h2>Confusion Matrix</h2>

<table class="table-report">

<tr>

<th></th>

<th>Prediksi Puas</th>

<th>Prediksi Tidak Puas</th>

</tr>

<tr>

<td><b>Actual Puas</b></td>

<td><?= $model['tp']; ?></td>

<td><?= $model['fn']; ?></td>

</tr>

<tr>

<td><b>Actual Tidak Puas</b></td>

<td><?= $model['fp']; ?></td>

<td><?= $model['tn']; ?></td>

</tr>

</table>

</div>

</div>

<div class="button-group">

<a href="report.php" class="btn">

⬅ Kembali

</a>

<button
onclick="downloadPDF('Report_Ringkasan.pdf')"
class="btn">

📄 Download PDF

</button>

</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script src="js/download_pdf.js"></script>

<!-- TAMBAHKAN DI SINI -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('pieChart'),{

type:'pie',

data:{

labels:<?= json_encode($label); ?>,

datasets:[{

data:<?= json_encode($dataChart); ?>,

backgroundColor:[
'#198754',
'#dc3545'
]

}]

},

options:{

responsive:true,

plugins:{

legend:{
position:'bottom'
}

}

}

});

</script>

</body>

</html>