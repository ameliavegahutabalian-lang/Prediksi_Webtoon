<?php

// Hilangkan batas waktu eksekusi
set_time_limit(0);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '1024M');

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Lokasi Python
$python = "python";

// Lokasi file labeling.py
$script = __DIR__ . "/python/labeling.py";

// Jalankan Python
$output = shell_exec("\"$python\" \"$script\" 2>&1");

// Simpan log
file_put_contents("logs_labeling.txt", $output);

// Cek hasil
if (strpos($output, "PELABELAN BERHASIL") !== false) {

    header("Location: hasil_labeling.php");
    exit;

} else {

    echo "<h2>Pelabelan Gagal</h2>";
    echo "<pre>$output</pre>";

}

?>