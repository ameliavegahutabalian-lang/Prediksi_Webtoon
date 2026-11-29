<?php

// =====================================================
// PENGATURAN PHP
// =====================================================

set_time_limit(0);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '1024M');

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// =====================================================
// CEK INPUT
// =====================================================

if (!isset($_POST['ulasan'])) {
    header("Location: prediksi.php");
    exit;
}

$ulasan = trim($_POST['ulasan']);

if ($ulasan == "") {
    echo "<script>
            alert('Ulasan tidak boleh kosong!');
            window.location='prediksi.php';
          </script>";
    exit;
}

// =====================================================
// SIMPAN ULASAN KE FILE SEMENTARA
// =====================================================

$tempFile = __DIR__ . "/temp_prediksi.txt";

file_put_contents($tempFile, $ulasan);

// =====================================================
// JALANKAN PYTHON
// =====================================================

$python = "python";
$script = __DIR__ . "/python/prediksi.py";

$output = shell_exec("\"$python\" \"$script\" 2>&1");

// =====================================================
// SIMPAN LOG
// =====================================================

file_put_contents(
    __DIR__ . "/logs_prediksi.txt",
    $output
);

// =====================================================
// TAMPILKAN OUTPUT PYTHON (SEMENTARA)
// =====================================================

if (strpos($output, "PREDIKSI BERHASIL") !== false) {

    header("Location: hasil_prediksi.php");
    exit;

} else {

    echo "<h2>Prediksi Gagal</h2>";
    echo "<pre>$output</pre>";

}
?>