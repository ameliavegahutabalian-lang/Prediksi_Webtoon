<?php
session_start();
include "config/koneksi.php";

/* ==========================
   FORMAT TANGGAL INDONESIA
========================== */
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

    return "Jakarta, "
        . sprintf("%02d", $pecah[2])
        . " "
        . $bulan[(int)$pecah[1]]
        . " "
        . $pecah[0];
}

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit;
}

$model = mysqli_query($koneksi,"
SELECT *
FROM model
ORDER BY id DESC
LIMIT 1
");

$m = mysqli_fetch_assoc($model);

$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM dataset
"));

$dataTraining = floor($total['jumlah'] * 0.8);
$dataTesting = $total['jumlah'] - $dataTraining;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Report Training</title>

    <link rel="stylesheet" href="css/report_detail.css">
</head>

<body>

<div class="container">

    <!-- =================== ISI REPORT =================== -->
    <div id="pdf-content">

        <h1>🌳 Report Training Decision Tree</h1>

        <p class="tanggal">
            Tanggal Cetak :
            <?= tanggalIndonesia(date('Y-m-d')); ?>
        </p>

        <p>
            Laporan proses pelatihan model klasifikasi menggunakan
            algoritma Decision Tree dengan pembobotan TF-IDF.
        </p>

        <hr>

        <!-- Informasi Training -->
        <div class="card">

            <h2>Informasi Training</h2>

            <table class="table-report">

                <tr><td>Algoritma</td><td>Decision Tree</td></tr>

                <tr><td>Pembobotan</td><td>TF-IDF</td></tr>

                <tr><td>Total Dataset</td><td><?= $total['jumlah']; ?></td></tr>

                <tr><td>Data Training</td><td><?= $dataTraining; ?></td></tr>

                <tr><td>Data Testing</td><td><?= $dataTesting; ?></td></tr>

                <tr><td>Criterion</td><td>Gini</td></tr>

                <tr><td>Random State</td><td>42</td></tr>

                <tr><td>Class Weight</td><td><b>Balanced</b></td></tr>

                <tr>
                    <td>Status Training</td>
                    <td style="color:green;font-weight:bold;">
                        Berhasil
                    </td>
                </tr>

                <tr>
                    <td>Tanggal Training</td>
                    <td><?= $m['created_at']; ?></td>
                </tr>

                <tr>
                    <td>Model</td>
                    <td>decision_tree_model.pkl</td>
                </tr>

            </table>

        </div>

        <!-- Informasi Tree -->
        <div class="card">

            <h2>Informasi Pohon Keputusan</h2>

            <table class="table-report">

                <tr>
                    <td>Jumlah Node</td>
                    <td><?= $m['jumlah_node']; ?></td>
                </tr>

                <tr>
                    <td>Kedalaman Pohon</td>
                    <td><?= $m['kedalaman']; ?></td>
                </tr>

                <tr>
                    <td>Jumlah Leaf</td>
                    <td><?= $m['jumlah_leaf']; ?></td>
                </tr>

            </table>

        </div>

        <!-- Visualisasi -->
        <div class="card">

            <h2>Visualisasi Decision Tree</h2>

            <div class="tree-image">

                <?php if(file_exists("gambar/decision_tree.png")){ ?>

                    <img src="gambar/decision_tree.png" alt="Decision Tree">

                <?php }else{ ?>

                    <p>
                        Gambar Decision Tree belum tersedia.
                        Silakan lakukan proses training terlebih dahulu.
                    </p>

                <?php } ?>

                <p class="caption">
                    Visualisasi struktur pohon keputusan hasil pelatihan
                    Decision Tree.
                </p>

            </div>

        </div>

    </div>
    <!-- ======= END PDF CONTENT ======= -->

    <!-- ======= TOMBOL ======= -->

    <div id="no-print" class="button-group">

        <a href="report.php" class="btn">
            ⬅ Kembali
        </a>

        <button
    onclick="window.open('report_training_print.php','_blank')"
    class="btn">
    📄 Cetak / Simpan PDF
</button>

    </div>

</div>

</body>
</html>