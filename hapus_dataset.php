<?php

include "config/koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi,"DELETE FROM dataset WHERE id='$id'");

header("Location: dataset.php");

?>