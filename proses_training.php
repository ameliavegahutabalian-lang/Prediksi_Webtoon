<?php

// Menghilangkan batas waktu eksekusi
set_time_limit(0);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '1024M');

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$python = "python";
$script = __DIR__ . "/python/training.py";

// Jalankan program Python
$output = shell_exec("\"$python\" \"$script\" 2>&1");

// Simpan log hasil training
file_put_contents("logs_training.txt", $output);

// Cek apakah training berhasil
if (strpos($output, "TRAINING BERHASIL") !== false) {

    header("Location: hasil_training.php");
    exit;

} else {

    echo "<h2>Training Gagal</h2>";
    echo "<pre>$output</pre>";

}

?>