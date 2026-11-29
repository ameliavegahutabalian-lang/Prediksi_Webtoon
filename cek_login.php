<?php
session_start();
include "config/koneksi.php";

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) > 0){

    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    
    header("Location: dashboard.php");
    exit;

}else{

    echo "<script>

    alert('Username atau Password Salah');

    window.location='login.php';

    </script>";

}

?>