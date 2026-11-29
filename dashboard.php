<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// ===============================
// TOTAL DATASET
// ===============================
$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM dataset
"));

// ===============================
// TOTAL SENTIMEN POSITIF
// ===============================
$positif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Positif'
"));

// ===============================
// TOTAL SENTIMEN NEGATIF
// ===============================
$negatif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Negatif'
"));

$dataTraining = floor($total['jumlah'] * 0.8);
$dataTesting  = $total['jumlah'] - $dataTraining;

// Total dataset
$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM dataset
"));

// Total positif
$positif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Positif'
"));

// Total negatif
$negatif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Negatif'
"));

// Ambil data model terbaru
$model = mysqli_query($koneksi,"
SELECT *
FROM model
ORDER BY id DESC
LIMIT 1
");

$m = mysqli_fetch_assoc($model);

// Total Dataset
$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM dataset
"));


// Jumlah Sentimen Positif
$positif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Positif'
"));

// Jumlah Sentimen Negatif
$negatif = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM sentimen
WHERE label='Negatif'
"));

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/dashboard.css">

</head>

<body>

<div class="wrapper">

    <div class="sidebar">

        <div class="logo">
            <img src="img/webtoon-logo.png" alt="Logo Webtoon">
            <span>WEBTOON</span>
        </div>

        <ul>

            <li><a href="#">Dashboard</a></li>

            <li><a href="dataset.php">Manajemen Dataset</a></li>

            <li><a href="preprocessing.php">Preprocessing</a></li>

            <li><a href="tfidf.php">Transformasi TF-IDF</a></li>

            <li><a href="training.php">Training Decision Tree</a></li>

            <li><a href="hasil_training.php">Pengujian Model</a></li>

            <li><a href="prediksi.php">Prediksi</a></li>

            <li><a href="report.php">Report</a></li>

        </ul>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

    <div class="content">

        <div class="header">

            <h1>Dashboard Prediksi Kepuasan Webtoon</h1>

            <h3>Halo, <?= $_SESSION['username']; ?></h3>

        </div>

        <div class="cards">

            <div class="card-box">
                <h6>Accuracy</h6>
                
                <h2><?= round($m['accuracy']*100,2); ?>%</h2>
            
            </div>
            

            <div class="card-box">
                <h6>Precision</h6>
                
                <h2><?= round($m['precision_score']*100,2); ?>%</h2>
            
            </div>

            <div class="card-box">
                <h6>Recall</h6>
                
                <h2><?= round($m['recall_score']*100,2); ?>%</h2>
            
            </div>

            <div class="card-box">
                <h6>F1 Score</h6>
                
                <h2><?= round($m['f1_score']*100,2); ?>%</h2>
            
            </div>

        </div>

        <div class="content-box">

            <div class="left">

                <div class="box besar grafik">
                    <h4>📊 Grafik Sentimen</h4>
                    
                    <canvas id="grafikSentimen"></canvas>
                
                </div>

                <div class="box kecil ringkasan">

    <h4>⚙ Informasi Model</h4>

    <div class="info-model">

        <div class="item">
            <span>Algoritma</span>
            <b>Decision Tree</b>
        </div>

        <div class="item">
            <span>Dataset</span>
            <b><?= $total['jumlah']; ?></b>
        </div>

        <div class="item">
            <span>Pembobotan</span>
            <b>TF-IDF</b>
        </div>

        <div class="item">
            <span>Status</span>
            <b>Aktif</b>
        </div>

        <div class="item">
            <span>Training</span>
            <b><?= $dataTraining; ?></b>
        </div>

        <div class="item">
            <span>Testing</span>
            <b><?= $dataTesting; ?></b>
        </div>

    </div>

</div>
</div> <!-- tutup left -->
        <div class="right">

                <div class="box tinggi confusion">

                    <h4>📋 Confusion Matrix</h4>
                    
                    <table class="table table-bordered text-center confusion-table">
                        
                        <thead>
                            <tr>
                                <th></th>
                                <th colspan="2">Prediksi</th>
                            </tr>
                            
                            <tr>
                                <th>Aktual</th>
                                <th>Positif</th>
                                <th>Negatif</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            
                            <tr>
                                <th>Positif</th>
                                <td><?= $m['tp']; ?></td>
                                <td><?= $m['fn']; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Negatif</th>
                                <td><?= $m['fp']; ?></td>
                                <td><?= $m['tn']; ?></td>
                            </tr>
                        
                        </tbody>
                    
                    </table>
                    
                    <hr>
                    
                    <div class="keterangan-confusion">
                        <h6><b>Keterangan :</b></h6>
                        
                        <ul>
                            <li><b>TP (True Positive)</b> : Data positif diprediksi positif.</li>
                            <li><b>TN (True Negative)</b> : Data negatif diprediksi negatif.</li>
                            <li><b>FP (False Positive)</b> : Data negatif diprediksi positif.</li>
                            <li><b>FN (False Negative)</b> : Data positif diprediksi negatif.</li>
                        </ul>
                    
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikSentimen');

new Chart(ctx,{

    type:'bar',

    data:{

        labels:['Positif','Negatif'],

        datasets:[{

            label:'Jumlah Dataset',

            data:[
                <?= $positif['jumlah']; ?>,
                <?= $negatif['jumlah']; ?>
            ],

            backgroundColor:[
                '#00D564',
                '#FF5C5C'
            ],

            borderRadius:10

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        plugins:{
            legend:{
                display:false
            }
        },

        scales:{
            y:{
                beginAtZero:true
            }
        }

    }

});

</script>

</body>
</html>