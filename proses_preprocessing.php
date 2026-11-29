<?php

// Hilangkan batas waktu
set_time_limit(0);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '1024M');

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$python = "python";
$script = __DIR__ . "/python/preprocessing.py";

// Jalankan Python
$output = shell_exec("\"$python\" \"$script\" 2>&1");

// Simpan log
file_put_contents("logs_preprocessing.txt", $output);

// Cek hasil preprocessing
if (strpos($output, "PREPROCESSING BERHASIL") !== false) {

    header("Location: hasil_preprocessing.php");
    exit;

} else {

    echo "<h2>Preprocessing Gagal</h2>";
    echo "<pre>$output</pre>";

}

?>