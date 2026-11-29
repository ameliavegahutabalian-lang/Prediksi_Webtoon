<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location:index.php");
    exit;
}

/* =====================================================
   MODEL TERBARU
===================================================== */

$model = mysqli_query($koneksi,"
SELECT *
FROM model
ORDER BY id DESC
LIMIT 1
");

$m = mysqli_fetch_assoc($model);

/* =====================================================
   TOTAL DATASET
===================================================== */

$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM dataset
"));

/* =====================================================
   PREPROCESSING
===================================================== */

$preprocessing = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM preprocessing
"));

/* =====================================================
   SENTIMEN
===================================================== */

$positif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Positif'
"));

$negatif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Negatif'
"));

/* =====================================================
   TRAINING & TESTING
===================================================== */

$dataTraining = floor($total['jumlah'] * 0.8);
$dataTesting  = $total['jumlah'] - $dataTraining;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Report</title>

<link rel="stylesheet" href="css/report.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="container">

<div class="top-button">

<button
class="btn-download"
onclick="downloadPDF()">

📄 Download PDF

</button>

<a
href="dashboard.php"
class="btn-dashboard">

🏠 Dashboard

</a>

</div>

<div class="header-report">

<h1>

LAPORAN HASIL PREDIKSI
KEPUASAN PENGGUNA
APLIKASI WEBTOON

</h1>

<h3>

Menggunakan
Algoritma Decision Tree

</h3>

<p>

Tanggal Cetak :

<?= date("d F Y"); ?>

</p>

</div>

<div class="grid">

<div class="card">

<h2>⚙ Informasi Model</h2>

<div class="info-model">

<div class="item">

<span>Algoritma</span>

<b>Decision Tree</b>

</div>

<div class="item">

<span>Pembobotan</span>

<b>TF-IDF</b>

</div>

<div class="item">

<span>Total Dataset</span>

<b><?= $total['jumlah']; ?></b>

</div>

<div class="item">

<span>Training</span>

<b><?= $dataTraining; ?></b>

</div>

<div class="item">

<span>Testing</span>

<b><?= $dataTesting; ?></b>

</div>

<div class="item">

<span>Status</span>

<b style="color:green">

Aktif

</b>

</div>

</div>

</div>


<!-- ===========================================
     DISTRIBUSI SENTIMEN
=========================================== -->

<div class="card chart-card">

    <h2>📊 Distribusi Sentimen</h2>

    <div class="chart-box">

        <canvas
            id="pieChart"
            width="350"
            height="350">
        </canvas>

    </div>

</div>

<!-- ===========================================
     EVALUASI MODEL
=========================================== -->

<div class="metrics">

    <div class="metric-card">

        <h4>Accuracy</h4>

        <h2>

            <?= number_format($m['accuracy']*100,2); ?>%

        </h2>

    </div>

    <div class="metric-card">

        <h4>Precision</h4>

        <h2>

            <?= number_format($m['precision_score']*100,2); ?>%

        </h2>

    </div>

    <div class="metric-card">

        <h4>Recall</h4>

        <h2>

            <?= number_format($m['recall_score']*100,2); ?>%

        </h2>

    </div>

    <div class="metric-card">

        <h4>F1 Score</h4>

        <h2>

            <?= number_format($m['f1_score']*100,2); ?>%

        </h2>

    </div>

</div>

<!-- ===========================================
     CONFUSION MATRIX
=========================================== -->

<div class="confusion-card">

<h2>📋 Confusion Matrix</h2>

<table class="confusion-table">

<thead>

<tr>

<th></th>

<th>Prediksi Positif</th>

<th>Prediksi Negatif</th>

</tr>

</thead>

<tbody>

<tr>

<th>Aktual Positif</th>

<td><?= $m['tp']; ?></td>

<td><?= $m['fn']; ?></td>

</tr>

<tr>

<th>Aktual Negatif</th>

<td><?= $m['fp']; ?></td>

<td><?= $m['tn']; ?></td>

</tr>

</tbody>

</table>

</div>

<div class="keterangan">

<h3>Keterangan</h3>

<ul>

<li>

<b>TP (True Positive)</b>

Data Positif diprediksi Positif.

</li>

<li>

<b>TN (True Negative)</b>

Data Negatif diprediksi Negatif.

</li>

<li>

<b>FP (False Positive)</b>

Data Negatif diprediksi Positif.

</li>

<li>

<b>FN (False Negative)</b>

Data Positif diprediksi Negatif.

</li>

</ul>

</div>

<script>

const positif = <?= (int)$positif['jumlah']; ?>;
const negatif = <?= (int)$negatif['jumlah']; ?>;

const ctx = document.getElementById('pieChart');

new Chart(ctx,{

    type:'pie',

    data:{

        labels:[
            'Positif',
            'Negatif'
        ],

        datasets:[{

            data:[
                positif,
                negatif
            ],

            backgroundColor:[
                '#4CAF50',
                '#F44336'
            ],

            borderColor:'#ffffff',

            borderWidth:2

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        plugins:{

            legend:{

                position:'bottom'

            }

        }

    }

});

function downloadPDF(){

    window.print();

}

</script>

</div>

</body>

</html>