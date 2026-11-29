<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    padding:0;
    background:#00e05b;
    font-family: "Times New Roman", serif;
}

.judul{
    text-align:center;
    margin-top:40px;
    margin-bottom:40px;
    font-size:42px;
    font-weight:bold;
    color:#082a63;
}

.wrapper{
    width:1100px;
    margin:auto;
}

.left{
    display:flex;
    justify-content:center;
    align-items:center;
}

.left img{
    width:420px;
}

.login-card{

    background:white;
    border-radius:18px;
    padding:35px;
    box-shadow:0 5px 20px rgba(0,0,0,.25);

}

.login-card h2{

    text-align:center;
    margin-bottom:30px;

}

.form-control{

    height:55px;
    border-radius:14px;
    background:#e6e6e6;

}

.form-control:focus{

    box-shadow:none;

}

.btn-login{

    background:#00d95f;
    color:white;
    width:100%;
    height:55px;
    border:none;
    border-radius:18px;
    font-size:25px;
    font-weight:bold;
    margin-top:25px;

}

.btn-login:hover{

    background:#00b94f;
    color:white;

}

.opsi{

    display:flex;
    justify-content:space-between;
    margin-bottom:25px;
    font-size:15px;

}

a{

    text-decoration:none;

}

</style>

</head>

<body>

<h1 class="judul">
Prediksi Kepuasan Pengguna Aplikasi Webtoon
</h1>

<div class="container wrapper">

<div class="row align-items-center">

<div class="col-md-6 left">

<img src="img/webtoon.png">

</div>

<div class="col-md-5 offset-md-1">

<div class="login-card">

<h2>Selamat Datang</h2>

<form action="cek_login.php" method="POST">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<button class="btn-login">
LOGIN
</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>