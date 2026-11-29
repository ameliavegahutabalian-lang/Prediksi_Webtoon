<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Mengecek apakah file dipilih
if (!isset($_FILES['file_csv']) || $_FILES['file_csv']['error'] != 0) {
    die("File belum dipilih.");
}

$file = $_FILES['file_csv'];

$namaFile = $file['name'];
$tmpFile  = $file['tmp_name'];
$ukuran   = $file['size'];

$ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

// Validasi ekstensi
if ($ext != "csv") {
    echo "<script>
        alert('File yang diupload harus berformat CSV!');
        window.history.back();
    </script>";
    exit;
}

// Folder upload
$folderUpload = "uploads/";

// Membuat folder jika belum ada
if (!is_dir($folderUpload)) {
    mkdir($folderUpload, 0777, true);
}

// Nama file baru
$namaBaru = date("YmdHis") . "_" . $namaFile;

// Pindahkan file
if (!move_uploaded_file($tmpFile, $folderUpload . $namaBaru)) {
    die("Gagal mengupload file.");
}

// Membuka file CSV
$fileCSV = fopen($folderUpload . $namaBaru, "r");

// Lewati header
fgetcsv($fileCSV);

// Counter data berhasil disimpan
$jumlahData = 0;

// Membaca setiap baris
while (($data = fgetcsv($fileCSV, 1000, ",")) !== FALSE) {

    // Pastikan jumlah kolom sesuai
    if(count($data) < 5){
        continue;
    }

    // Kolom CSV
    $tanggal = date("Y-m-d", strtotime(trim($data[1])));
    $nama    = mysqli_real_escape_string($koneksi, trim($data[2]));
    $ulasan  = mysqli_real_escape_string($koneksi, trim($data[3]));
    $rating  = (int)$data[4];

    // Simpan ke database
    mysqli_query($koneksi,"
        INSERT INTO dataset
        (
            tanggal,
            nama_pengguna,
            ulasan,
            rating
        )
        VALUES
        (
            '$tanggal',
            '$nama',
            '$ulasan',
            '$rating'
        )
    ");

    $jumlahData++;
}

fclose($fileCSV);

echo "
<script>
alert('Upload berhasil. $jumlahData data berhasil disimpan.');
window.location='dataset.php';
</script>
";
?>