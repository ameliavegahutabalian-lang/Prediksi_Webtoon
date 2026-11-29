<?php

set_time_limit(0);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '2048M');

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$python = "python";
$script = __DIR__ . "/python/tfidf.py";

$output = shell_exec("\"$python\" \"$script\" 2>&1");

file_put_contents("logs_tfidf.txt", $output);

if(strpos($output,"TFIDF BERHASIL") !== false){

    header("Location: hasil_tfidf.php");
    exit;

}else{

    echo "<h2>TF-IDF Gagal</h2>";
    echo "<pre>$output</pre>";

}
?>