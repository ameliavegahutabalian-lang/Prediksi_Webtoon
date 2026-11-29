<?php

include "config/koneksi.php";

// Hapus data yang memiliki foreign key terlebih dahulu
mysqli_query($koneksi, "DELETE FROM sentimen");
mysqli_query($koneksi, "DELETE FROM preprocessing");
mysqli_query($koneksi, "DELETE FROM tfidf");
mysqli_query($koneksi, "DELETE FROM prediksi");

// Baru hapus dataset
mysqli_query($koneksi, "DELETE FROM dataset");

header("Location: dataset.php");

?>