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

/*====================================
TOTAL DATA TFIDF
====================================*/

$total = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT COUNT(*) AS jumlah
FROM tfidf
"));

/*====================================
AMBIL DATA TFIDF
====================================*/

$data = mysqli_query($koneksi,"
SELECT
    t.id,
    d.nama_pengguna,
    d.ulasan,
    t.hasil,
    s.label
FROM tfidf t
INNER JOIN dataset d
    ON t.dataset_id=d.id
LEFT JOIN sentimen s
    ON t.dataset_id=s.dataset_id
ORDER BY t.id ASC
LIMIT 20
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Report TF-IDF</title>

<link rel="stylesheet" href="css/report_detail.css">

</head>

<body>

<div class="container">

<div id="pdf-content">

<h1>📑 Report Transformasi TF-IDF</h1>

<p class="tanggal">
Tanggal Cetak :
<?= tanggalIndonesia(date('Y-m-d')); ?>
</p>

<p>
Laporan hasil transformasi pembobotan TF-IDF terhadap dataset ulasan Webtoon
yang digunakan pada proses pelatihan model Decision Tree.
</p>

<hr>

<div class="card">

<h2>Informasi TF-IDF</h2>

<table class="table-report">

<tr>
<td>Metode</td>
<td>TF-IDF</td>
</tr>

<tr>
<td>Jumlah Data</td>
<td><?= $total['jumlah']; ?></td>
</tr>

<tr>
<td>Status</td>
<td style="color:green;font-weight:bold;">
Berhasil
</td>
</tr>

</table>

</div>

<div class="card">

<h2>Contoh Hasil Transformasi TF-IDF</h2>

<table class="table-report">

<thead>

<tr>

<th>No</th>

<th>Nama Pengguna</th>

<th>Ulasan</th>

<th>Label</th>

<th>Bobot TF-IDF</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_pengguna']; ?></td>

<td><?= $row['ulasan']; ?></td>

<td><?= $row['label']; ?></td>

<td>

<pre><?= substr($row['hasil'],0,100); ?>...</pre>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<!-- Tombol -->

<div id="no-print" class="button-group">

<a href="report.php" class="btn">
⬅ Kembali
</a>

<button
onclick="window.open('report_tfidf_print.php','_blank')"
class="btn">

📄 Cetak / Simpan PDF

</button>

</div>

</div>

</body>

</html>